# LibreNMS alerting (Discord)

- Transport: **Discord NOC** (type `discord`), webhook URL stored in the LibreNMS database
  (`alert_transports.transport_config`). The URL is a secret and is not kept in git.
- Rules (both send to Discord NOC, delay 5 min, repeat hourly, recovery message on):
  1. **Device Down** (critical) - `macros.device_down`
  2. **Key Port Down** (critical) - ports 1 (MikroTik ether1), 14/15 (Salleri Mimosa AP eth1/wifi0),
     51/52/57 (Cherem switch ge1/2, ge1/3, ge1/8) when operationally down
- Manage in the UI: Alerts -> Alert Rules / Alert Transports.
- Re-create the webhook: Discord channel settings -> Integrations -> Webhooks.
