#!/usr/bin/env python3
"""
Script de détection de marques en LOCAL via CLIP (OpenAI).
Aucune clé API nécessaire. Le modèle s'exécute sur votre machine.

Prérequis (à installer via pip):
    pip install torch torchvision transformers Pillow tqdm

Usage:
    python scripts/detect_brands_local.py

Note:
    Premier lancement : téléchargement du modèle CLIP (~600 Mo).
    Traitement : environ 0.5-2 sec/image selon votre GPU/CPU.
"""

import os
import json
import glob
from pathlib import Path
from PIL import Image
from tqdm import tqdm

try:
    import torch
    from transformers import CLIPProcessor, CLIPModel
except ImportError:
    print("ERROR: Les bibliothèques requises ne sont pas installées.")
    print("Exécutez:")
    print("  pip install torch torchvision transformers Pillow tqdm")
    exit(1)

# Configuration
IMG_DIR = Path(__file__).resolve().parent.parent / "assets" / "img"
OUTPUT_FILE = Path(__file__).resolve().parent.parent / "includes" / "brands_mapping_local.json"

# Liste des labels (marques) que CLIP va tester pour chaque image
BRAND_LABELS = [
    "Nike", "Adidas", "Air Jordan", "Yeezy",
    "Gucci", "Prada", "Balenciaga", "Saint Laurent", "Versace",
    "Valentino", "Alexander McQueen", "Golden Goose", "Off-White",
    "Burberry", "New Balance", "Puma", "Converse", "Vans",
    "Maison Margiela", "Christian Louboutin", "Givenchy", "Fendi",
    "Dolce and Gabbana", "Lanvin", "Moschino", "Salvatore Ferragamo",
    "Tom Ford", "Y-3", "Rick Owens", "Amiri",
    "Louis Vuitton", "Chanel", "Dior", "Hermes", "Celine", "Loewe",
    "Bottega Veneta", "Asics", "Salomon", "Hoka", "On Running",
    "Veja", "Common Projects", "Axel Arigato"
]


def load_model():
    """Charge le modèle CLIP et le processor."""
    device = "cuda" if torch.cuda.is_available() else "cpu"
    print(f"Chargement du modèle CLIP sur {device}...")
    model = CLIPModel.from_pretrained("openai/clip-vit-base-patch32").to(device)
    processor = CLIPProcessor.from_pretrained("openai/clip-vit-base-patch32")
    model.eval()
    return model, processor, device


def classify_image(image_path: Path, model, processor, device, labels):
    """Classifie une image et retourne la marque la plus probable."""
    try:
        image = Image.open(image_path).convert("RGB")
    except Exception as e:
        print(f"  Impossible d'ouvrir {image_path.name}: {e}")
        return "Unknown"
    
    # Prépare les entrées
    text_inputs = processor(text=[f"a photo of {b} shoes" for b in labels],
                            return_tensors="pt", padding=True)
    image_input = processor(images=image, return_tensors="pt")
    
    # Déplace sur le device
    text_inputs = {k: v.to(device) for k, v in text_inputs.items()}
    image_input = {k: v.to(device) for k, v in image_input.items()}
    
    # Inférence
    with torch.no_grad():
        image_features = model.get_image_features(**image_input)
        text_features = model.get_text_features(**text_inputs)
        
        # Normalise
        image_features = image_features / image_features.norm(p=2, dim=-1, keepdim=True)
        text_features = text_features / text_features.norm(p=2, dim=-1, keepdim=True)
        
        # Similarité cosinus
        similarity = (image_features @ text_features.T).squeeze(0)
        probs = similarity.softmax(dim=0)
    
    # Meilleure correspondance
    best_idx = probs.argmax().item()
    confidence = probs[best_idx].item()
    best_brand = labels[best_idx]
    
    # Seuil de confiance (CLIP n'est pas toujours parfait sur des crops chaussures)
    # Si confiance très faible, on met Unknown
    if confidence < 0.15:
        return "Unknown"
    
    return best_brand


def main():
    print("=" * 60)
    print("DETECTION DE MARQUES - CLIP (Local)")
    print("=" * 60)
    
    model, processor, device = load_model()
    
    image_files = sorted(glob.glob(str(IMG_DIR / "*.jpg")))
    total = len(image_files)
    print(f"\nImages trouvées: {total}")
    print(f"Dossier: {IMG_DIR}")
    print(f"Fichier de sortie: {OUTPUT_FILE}")
    print(f"Marques testées: {len(BRAND_LABELS)}")
    print("-" * 60)
    
    if total == 0:
        print("Aucune image trouvée!")
        return
    
    mapping = {}
    for img_path in tqdm(image_files, desc="Analyse"):
        brand = classify_image(Path(img_path), model, processor, device, BRAND_LABELS)
        mapping[Path(img_path).name] = brand
    
    # Sauvegarde
    OUTPUT_FILE.parent.mkdir(parents=True, exist_ok=True)
    with open(OUTPUT_FILE, "w", encoding="utf-8") as f:
        json.dump(mapping, f, ensure_ascii=False, indent=2)
    
    print("-" * 60)
    print(f"TERMINÉ — Mapping sauvegardé dans: {OUTPUT_FILE}")
    
    # Stats
    brand_counts = {}
    for b in mapping.values():
        brand_counts[b] = brand_counts.get(b, 0) + 1
    print("\nTop 20 marques détectées:")
    for brand, count in sorted(brand_counts.items(), key=lambda x: -x[1])[:20]:
        print(f"  {brand}: {count}")


if __name__ == "__main__":
    main()

