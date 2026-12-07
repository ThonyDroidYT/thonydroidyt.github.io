#!/usr/bin/env python3
"""Genera music.json a partir de los MP3 de la carpeta Music."""
import json
from pathlib import Path\nfrom urllib.parse import quote
root = Path(__file__).parent
music = root / "Music"
tracks = []
if music.exists():
    for f in sorted(music.iterdir(), key=lambda p: p.name.lower()):
        if f.is_file() and f.suffix.lower() == ".mp3":
            tracks.append({
                "name": f.name,
                "title": f.stem,
                "artist": "Artista desconocido",
                "url": "Music/" + quote(f.name)
            })
(root / "music.json").write_text(
    json.dumps(tracks, ensure_ascii=False, indent=2), encoding="utf-8"
)
print(f"Catálogo generado: {len(tracks)} canciones")
