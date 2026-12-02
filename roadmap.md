# Security remediation roadmap

- [x] Review the completed security scan and identify the exact image and settings policies.
- [x] Apply scoped image reads and storefront-only settings reads without changing customer or order records.
- [ ] Verify anonymous, customer, Moderator, and Admin access separately, including signed image URLs.
- [ ] Run a fresh security scan and confirm the current build status.
- [ ] Report remaining findings and any access tests that could not be completed.

## XAMPP conversion

- [x] Confirmed public-content/catalog-only transfer; no live private or operational records are copied.
- [x] Approved the conversion plan and confirmed Moderator payment-status access only.
- [x] Mapped existing public routes, storefront flows, staff modules, visual assets, and roles.
- [ ] Build the standalone PHP/MySQL foundation, schema, and public-only seed data.
- [ ] Implement storefront, customer accounts, checkout, WhatsApp handoff, order tracking, and customer history.
- [ ] Implement complete Admin and restricted Moderator dashboards with server-side authorization.
- [ ] Test available PHP/MySQL runtime, JavaScript, route coverage, permissions, responsive screens, and local media.
- [ ] Generate and inspect the complete XAMPP ZIP; report any checks unavailable in this sandbox.