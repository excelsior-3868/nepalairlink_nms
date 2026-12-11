# Maps in LibreNMS

- **Weathermap** (plugin): `core` (full) and `core-card` (dashboard card). Configs in `nms-stack/weathermap-maps/`.
- **Custom Map 1** "Salleri-Cherem Network": the original map, plain dark background. Not modified.
- **Custom Map 2** "Salleri-Cherem Network (OSM map)": copy of map 1 with an OpenStreetMap background
  (centre approx. 27.51 N, 86.58 E, zoom 12, Streets layer). Node positions are still the old schematic
  ones; they are placeholders until real site coordinates are supplied.
- **Live geo map** (`weathermap/geo/`): zoomable OSM/satellite page, reads `output/core-geo.data`, which the `core` map writes
  (`DATAOUTPUTFILE`). Coordinates in `geo/config.js` are placeholders until real ones are supplied.
  The separate still-image `core-osm` Weathermap was removed.
