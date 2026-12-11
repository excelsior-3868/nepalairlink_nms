// Geo map configuration.
// PLACEHOLDER COORDINATES: derived from the old schematic layout, NOT real site positions.
// Replace lat/lng below with the real values (decimal degrees) and reload the page.
window.GEO_CONFIG = {
  "center": [
    27.51,
    86.58
  ],
  "zoom": 12,
  "nodes": [
    {
      "id": "internet",
      "label": "Internet / VPN",
      "lat": 27.58742,
      "lng": 86.46515
    },
    {
      "id": "mikrotik",
      "label": "Salleri MikroTik",
      "lat": 27.54602,
      "lng": 86.42464
    },
    {
      "id": "kangel_sw",
      "label": "Kangel DC Switch",
      "lat": 27.54481,
      "lng": 86.57501
    },
    {
      "id": "salleri_ap",
      "label": "Salleri Mimosa AP",
      "lat": 27.51436,
      "lng": 86.49605
    },
    {
      "id": "cherem",
      "label": "Cherem Repeater",
      "lat": 27.45954,
      "lng": 86.46515
    },
    {
      "id": "cherem_sw",
      "label": "Cherem Switch",
      "lat": 27.45954,
      "lng": 86.59012
    },
    {
      "id": "kothe",
      "label": "Kothe",
      "lat": 27.42572,
      "lng": 86.51047
    },
    {
      "id": "thannak",
      "label": "Thannak Repeater",
      "lat": 27.41962,
      "lng": 86.65226
    },
    {
      "id": "khare",
      "label": "Khare",
      "lat": 27.40134,
      "lng": 86.56883
    }
  ],
  "links": [
    {
      "id": "internet-mikrotik",
      "a": "internet",
      "b": "mikrotik",
      "far": null,
      "bw": 1000000000.0
    },
    {
      "id": "mikrotik-kangel_sw",
      "a": "mikrotik",
      "b": "kangel_sw",
      "far": "kangel_sw",
      "bw": 1000000000.0
    },
    {
      "id": "mikrotik-salleri_ap",
      "a": "mikrotik",
      "b": "salleri_ap",
      "far": "salleri_ap",
      "bw": 1000000000.0
    },
    {
      "id": "salleri_ap-cherem",
      "a": "salleri_ap",
      "b": "cherem",
      "far": "cherem",
      "bw": 300000000.0
    },
    {
      "id": "cherem-cherem_sw",
      "a": "cherem",
      "b": "cherem_sw",
      "far": "cherem_sw",
      "bw": 1000000000.0
    },
    {
      "id": "cherem_sw-kothe",
      "a": "cherem_sw",
      "b": "kothe",
      "far": "kothe",
      "bw": 300000000.0
    },
    {
      "id": "cherem_sw-thannak",
      "a": "cherem_sw",
      "b": "thannak",
      "far": "thannak",
      "bw": 300000000.0
    },
    {
      "id": "thannak-khare",
      "a": "thannak",
      "b": "khare",
      "far": "khare",
      "bw": 300000000.0
    }
  ]
};
