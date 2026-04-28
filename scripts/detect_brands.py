#!/usr/bin/env python3
"""
Script de détection de marques via Google Cloud Vision API.
Analyse toutes les images du dossier assets/img/ et génère
un fichier JSON de mapping : image -> marque détectée.

Prérequis:
    pip install google-cloud-vision
    Définir la variable d'environnement GOOGLE_APPLICATION_CREDENTIALS
    pointant vers votre fichier de clés JSON Google Cloud.

Usage:
    python scripts/detect_brands.py
"""

import os
import json
import glob
from pathlib import Path
from concurrent.futures import ThreadPoolExecutor, as_completed

try:
    from google.cloud import vision
    from google.cloud.vision_v1 import types
except ImportError:
    print("ERROR: google-cloud-vision n'est pas installé.")
    print("Exécutez: pip install google-cloud-vision")
    exit(1)

# Configuration
IMG_DIR = Path(__file__).resolve().parent.parent / "assets" / "img"
OUTPUT_FILE = Path(__file__).resolve().parent.parent / "includes" / "brands_mapping.json"
BATCH_SIZE = 10  # Nombre d'images à traiter en parallèle

# Marques de référence connues (pour affiner la détection)
KNOWN_BRANDS = {
    "nike", "adidas", "jordan", "gucci", "prada", "balenciaga",
    "saint laurent", "versace", "valentino", "alexander mcqueen",
    "golden goose", "off-white", "burberry", "new balance", "puma",
    "converse", "vans", "maison margiela", "christian louboutin",
    "givenchy", "fendi", "dolce & gabbana", "lanvin", "moschino",
    "salvatore ferragamo", "tom ford", "y-3", "rick owens", "amiri",
    "louis vuitton", "chanel", "dior", "hermes", "celine", "loewe",
    "bottega veneta", "saintlaurent", "yeezy", "asics", "salomon",
    "hoka", "on running", "veja", "common projects", "axel arigato"
}


def normalize_brand(text: str) -> str:
    """Normalise le texte de marque détecté."""
    text = text.lower().strip()
    # Supprime les caractères spéciaux superflus
    text = text.replace("®", "").replace("™", "").replace("©", "")
    
    # Correspondances approximatives
    if "nike" in text:
        return "Nike"
    if "adidas" in text or "y-3" in text:
        return "Adidas"
    if "jordan" in text or "air jordan" in text:
        return "Jordan"
    if "gucci" in text:
        return "Gucci"
    if "prada" in text:
        return "Prada"
    if "balenciaga" in text:
        return "Balenciaga"
    if "saint" in text and "laurent" in text:
        return "Saint Laurent"
    if "versace" in text:
        return "Versace"
    if "valentino" in text:
        return "Valentino"
    if "mcqueen" in text or "alexander mcqueen" in text:
        return "Alexander McQueen"
    if "golden goose" in text:
        return "Golden Goose"
    if "off-white" in text or "off white" in text or "virgil" in text:
        return "Off-White"
    if "burberry" in text:
        return "Burberry"
    if "new balance" in text or "newbalance" in text:
        return "New Balance"
    if "puma" in text:
        return "Puma"
    if "converse" in text:
        return "Converse"
    if "vans" in text:
        return "Vans"
    if "margiela" in text or "maison margiela" in text:
        return "Maison Margiela"
    if "louboutin" in text:
        return "Christian Louboutin"
    if "givenchy" in text:
        return "Givenchy"
    if "fendi" in text:
        return "Fendi"
    if "dolce" in text or "gabbana" in text:
        return "Dolce & Gabbana"
    if "lanvin" in text:
        return "Lanvin"
    if "moschino" in text:
        return "Moschino"
    if "ferragamo" in text:
        return "Salvatore Ferragamo"
    if "tom ford" in text:
        return "Tom Ford"
    if "rick owens" in text:
        return "Rick Owens"
    if "amiri" in text:
        return "Amiri"
    if "louis vuitton" in text or "lv" == text:
        return "Louis Vuitton"
    if "chanel" in text:
        return "Chanel"
    if "dior" in text:
        return "Dior"
    if "hermes" in text or "hermès" in text:
        return "Hermès"
    if "celine" in text:
        return "Celine"
    if "loewe" in text:
        return "Loewe"
    if "bottega" in text:
        return "Bottega Veneta"
    if "yeezy" in text:
        return "Yeezy"
    if "asics" in text:
        return "Asics"
    if "salomon" in text:
        return "Salomon"
    if "hoka" in text:
        return "Hoka"
    if "on running" in text or "onrunning" in text:
        return "On Running"
    if "veja" in text:
        return "Veja"
    if "common projects" in text:
        return "Common Projects"
    if "axel arigato" in text:
        return "Axel Arigato"
    
    # Si aucune correspondance exacte, retourne le texte original capitalisé
    return text.title()


def detect_brands_in_image(image_path: Path, client: vision.ImageAnnotatorClient) -> dict:
    """Analyse une image et retourne les marques/logos détectés."""
    with open(image_path, "rb") as f:
        content = f.read()
    
    image = types.Image(content=content)
    results = {
        "filename": image_path.name,
        "logos": [],
        "labels": [],
        "texts": [],
        "best_guess": "Unknown"
    }
    
    # 1. Détection de logos
    try:
        logo_response = client.logo_detection(image=image)
        logos = logo_response.logo_annotations
        for logo in logos:
            if logo.score > 0.6:  # Seulement si confiance > 60%
                results["logos"].append({
                    "name": logo.description,
                    "confidence": round(logo.score, 3)
                })
    except Exception as e:
        print(f"  Logo detection error for {image_path.name}: {e}")
    
    # 2. Détection de labels (pour repérer des marques dans les descriptions)
    try:
        label_response = client.label_detection(image=image)
        labels = label_response.label_annotations
        for label in labels:
            if label.score > 0.7:
                results["labels"].append({
                    "description": label.description,
                    "confidence": round(label.score, 3)
                })
    except Exception as e:
        print(f"  Label detection error for {image_path.name}: {e}")
    
    # 3. Détection de texte (OCR) pour lire la marque sur la chaussure/boîte
    try:
        text_response = client.text_detection(image=image)
        texts = text_response.text_annotations
        if texts:
            full_text = texts[0].description
            results["texts"] = [t.description for t in texts[1:11]]  # Top 10 textes
            
            # Cherche une marque connue dans le texte OCR
            full_text_lower = full_text.lower()
            for brand in KNOWN_BRANDS:
                if brand in full_text_lower:
                    results["best_guess"] = normalize_brand(brand)
                    break
    except Exception as e:
        print(f"  Text detection error for {image_path.name}: {e}")
    
    # 4. Détermine la meilleure marque
    if results["logos"]:
        # Priorité au logo détecté
        results["best_guess"] = normalize_brand(results["logos"][0]["name"])
    elif results["best_guess"] == "Unknown" and results["labels"]:
        # Essaie de trouver une marque dans les labels
        for label in results["labels"]:
            guess = normalize_brand(label["description"])
            if guess.lower() not in {"footwear", "shoe", "sneakers", "fashion", "clothing", "apparel"}:
                if any(kb in label["description"].lower() for kb in KNOWN_BRANDS):
                    results["best_guess"] = guess
                    break
    
    return results


def main():
    print("=" * 60)
    print("DETECTION DE MARQUES - Google Cloud Vision API")
    print("=" * 60)
    
    # Vérifie les credentials
    if "GOOGLE_APPLICATION_CREDENTIALS" not in os.environ:
        print("\nATTENTION: GOOGLE_APPLICATION_CREDENTIALS non défini.")
        print("Veuillez définir cette variable d'environnement:")
        print('  set GOOGLE_APPLICATION_CREDENTIALS=C:\\chemin\\vers\\credentials.json')
        print("\nOu créez un fichier .env à la racine du projet avec:")
        print("  GOOGLE_APPLICATION_CREDENTIALS=C:\\\\chemin\\\\vers\\\\credentials.json")
        return
    
    # Initialise le client
    try:
        client = vision.ImageAnnotatorClient()
        print("Client Google Vision initialisé avec succès.\n")
    except Exception as e:
        print(f"Erreur d'initialisation du client: {e}")
        return
    
    # Liste les images
    image_files = sorted(glob.glob(str(IMG_DIR / "*.jpg")))
    total = len(image_files)
    print(f"Images trouvées: {total}")
    print(f"Dossier: {IMG_DIR}")
    print(f"Fichier de sortie: {OUTPUT_FILE}")
    print("-" * 60)
    
    if total == 0:
        print("Aucune image trouvée!")
        return
    
    # Traitement avec thread pool pour accélérer
    mapping = {}
    processed = 0
    errors = 0
    
    with ThreadPoolExecutor(max_workers=BATCH_SIZE) as executor:
        future_to_file = {
            executor.submit(detect_brands_in_image, Path(f), client): f
            for f in image_files
        }
        
        for future in as_completed(future_to_file):
            image_path = future_to_file[future]
            try:
                result = future.result()
                mapping[result["filename"]] = result["best_guess"]
                processed += 1
                
                # Affiche la progression
                if processed % 10 == 0 or processed == total:
                    print(f"  Progression: {processed}/{total} ({processed*100//total}%)")
                    
            except Exception as e:
                print(f"  ERREUR sur {os.path.basename(image_path)}: {e}")
                mapping[os.path.basename(image_path)] = "Unknown"
                errors += 1
    
    # Sauvegarde le mapping
    OUTPUT_FILE.parent.mkdir(parents=True, exist_ok=True)
    with open(OUTPUT_FILE, "w", encoding="utf-8") as f:
        json.dump(mapping, f, ensure_ascii=False, indent=2)
    
    print("-" * 60)
    print(f"TRAITEMENT TERMINÉ")
    print(f"  Total images: {total}")
    print(f"  Traitées: {processed}")
    print(f"  Erreurs: {errors}")
    print(f"  Mapping sauvegardé dans: {OUTPUT_FILE}")
    
    # Statistiques des marques
    brand_counts = {}
    for brand in mapping.values():
        brand_counts[brand] = brand_counts.get(brand, 0) + 1
    
    print("\nRépartition des marques détectées:")
    for brand, count in sorted(brand_counts.items(), key=lambda x: -x[1])[:20]:
        print(f"  {brand}: {count}")


if __name__ == "__main__":
    main()

