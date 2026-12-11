# Maps in LibreNMS

- **Weathermap** (plugin): `core` (full) and `core-card` (dashboard card). Configs in `nms-stack/weathermap-maps/`.
- **Custom Map 1** "Salleri-Cherem Network": the original map, plain dark background. Not modified.
- **Custom Map 2** "Salleri-Cherem Network (OSM map)": copy of map 1 with an OpenStreetMap background
  (centre approx. 27.51 N, 86.58 E, zoom 12, Streets layer). Node positions are still the old schematic
  ones; they are placeholders until real site coordinates are supplied.
- **Weathermap `core-osm`**: same links/ping colours as `core`, drawn over a still OpenStreetMap image
  (`weathermap/images/osm-base.png`: z12 tiles x3031-3034, y1721-1723, fetched once from
  tile.openstreetmap.org; attribution is baked into the image). Node positions are placeholders
  until real coordinates are supplied.
