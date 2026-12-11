# LibreNMS alerting (Discord)

- Transport: **Discord NOC** (type `discord`), webhook URL stored in the LibreNMS database
  (`alert_transports.transport_config`). The URL is a secret and is not kept in git.
- Rules (both send to Discord NOC, delay 5 min, repeat hourly, recovery message on):
  1. **Device Down** (critical) - `macros.device_down`
  2. **Key Port Down** (critical) - ports 1 (MikroTik ether1), 14/15 (Salleri Mimosa AP eth1/wifi0),
     51/52/57 (Cherem switch ge1/2, ge1/3, ge1/8) when operationally down
  3. **Key Port High Utilisation** (warning) - same ports, >= 85% of port speed for 10 min
  4. **Device Rebooted** (warning) - SNMP devices whose uptime is under 10 min, one message per reboot
- Devices with the `ignore` flag set (no alerts): 3 Mappe OLT, 5/6/7 Kharikhola gear, 11 Cherem-Kothe PowerBeam,
  19 TP-Link Migma. They were already down when alerting was set up (2026-12-11). Clear the flag in the
  device's Settings when they are repaired.
  5. **Silenced Device Back Online** (warning) - fires when a device with the ignore flag is up for 5 min,
     then daily until the flag is cleared. This is the prompt to re-enable alerts for the six devices above.
- Manage in the UI: Alerts -> Alert Rules / Alert Transports.
- Re-create the webhook: Discord channel settings -> Integrations -> Webhooks.
