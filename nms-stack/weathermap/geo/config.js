// GENERATED from core.conf by build-config.php (2026-12-11T17:11:15+05:45) - do not edit by hand.
// Edit the map in the Weathermap editor; set real positions by clicking a dot on the geo map.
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
            "id": "salleri_ap",
            "label": "Salleri Mimosa AP",
            "lat": 27.51436,
            "lng": 86.49605
        },
        {
            "id": "cherem",
            "label": "Cherem Repeater",
            "lat": 27.45957,
            "lng": 86.46515
        },
        {
            "id": "cherem_sw",
            "label": "Cherem Switch",
            "lat": 27.45957,
            "lng": 86.59011
        },
        {
            "id": "kangel_sw",
            "label": "Kangel DC Switch",
            "lat": 27.5448,
            "lng": 86.57501
        },
        {
            "id": "kothe",
            "label": "Kothe",
            "lat": 27.42578,
            "lng": 86.51047
        },
        {
            "id": "thannak",
            "label": "Thannak Repeater",
            "lat": 27.4197,
            "lng": 86.65225
        },
        {
            "id": "khare",
            "label": "Khare",
            "lat": 27.40143,
            "lng": 86.56883
        }
    ],
    "links": [
        {
            "id": "internet-mikrotik",
            "port": 10,
            "a": "internet",
            "b": "mikrotik",
            "far": null,
            "bw": 1000000000
        },
        {
            "id": "mikrotik-kangel_sw",
            "port": 1,
            "a": "mikrotik",
            "b": "kangel_sw",
            "far": "kangel_sw",
            "bw": 1000000000
        },
        {
            "id": "mikrotik-salleri_ap",
            "port": 14,
            "a": "mikrotik",
            "b": "salleri_ap",
            "far": "salleri_ap",
            "bw": 1000000000
        },
        {
            "id": "salleri_ap-cherem",
            "port": 15,
            "a": "salleri_ap",
            "b": "cherem",
            "far": "cherem",
            "bw": 300000000
        },
        {
            "id": "cherem-cherem_sw",
            "port": 57,
            "a": "cherem",
            "b": "cherem_sw",
            "far": "cherem_sw",
            "bw": 1000000000
        },
        {
            "id": "cherem_sw-kothe",
            "port": 51,
            "a": "cherem_sw",
            "b": "kothe",
            "far": "kothe",
            "bw": 300000000
        },
        {
            "id": "cherem_sw-thannak",
            "port": 52,
            "a": "cherem_sw",
            "b": "thannak",
            "far": "thannak",
            "bw": 300000000
        },
        {
            "id": "thannak-khare",
            "a": "thannak",
            "b": "khare",
            "far": "khare",
            "bw": 300000000
        }
    ]
};
