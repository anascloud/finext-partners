# Decision Log

1. Custom table for partner data with indexes on partner_code, tier, completeness_score
2. Taxonomies for services field to drive public filtering
3. Save hook at priority 10 to ensure ACF fields are available
4. Use field keys (not field names) for ACF registration + local JSON sync
5. Post type 'partners' with public query, REST API, and archive enabled
6. Import dummy data is still slow, as I do not use wp_cli due to server restriction.