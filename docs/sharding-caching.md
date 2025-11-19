# Sharding & Caching Strategy (proposal)

- Sharding approach: range-based or tenant-based by vendor_id.
- Add `shard_id` to vendor/tenant model and use middleware to set DB connection dynamically.
- For this assignment, provide doc + migration to add `shard_id` if needed.

Caching:
- Use Redis for caching product read endpoints.
- Cache tags for product: `products:product_{id}`
- Invalidate cache on update.
