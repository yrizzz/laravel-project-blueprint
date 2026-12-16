<!-- LOVABLE:BEGIN -->
> [!IMPORTANT]
> This project is connected to [Lovable](https://lovable.dev). Avoid rewriting
> published git history — force pushing, or rebasing/amending/squashing commits
> that are already pushed — as it rewrites history on Lovable's side and the
> user will likely lose their project history.
>
> Commits you push to the connected branch sync back to Lovable and show up in
> the editor, so keep the branch in a working state.

## What Lovable manages

Rules outside this block are the project's own. Change the pieces below in
Lovable, not by hand. With the [Lovable MCP](https://mcp.lovable.dev)
connected, `send_message` asks Lovable to do it; otherwise ask the user to
use the editor.

- **Database.** Do not add or edit `supabase/migrations/` or `drizzle/`.
  Ask Lovable to change the schema.
- **Generated files.** Do not edit a file whose header says it is automatically
  generated.
- **AI gateway.** Keep model calls on Lovable's gateway, and keep
  `LOVABLE_API_KEY` out of browser code.
- **Connectors.** Lovable provides native connectors. `list_connectors` shows
  which are enabled; `get_connector_setup_url` only returns the dashboard link. When a
  connector is enabled, calls go through the connector gateway and need
  `LOVABLE_API_KEY`. When Lovable does not provide one, users can bring their
  own key and store it in Secrets.
- **Secrets.** Lovable manages them. Do not put secret values in the repo.
<!-- LOVABLE:END -->

# AGENTS.md
# AI Coding Agent Instructions

## 1. Project Overview

Build an Office Equipment Catalog Application based on the approved PRD.

This is a Laravel application with:
- Laravel 13
- Livewire 4
- Tailwind CSS 4
- MySQL / MariaDB
- Vite
- Spatie Laravel Permission
- Laravel Session Authentication
- REST API returning JSON
- Pest or PHPUnit for automated testing

The application has two user roles:
- `admin`
- `viewer`

The primary goal is to deliver a secure, maintainable, responsive application that satisfies every requirement in the assessment.

**The PRD is the source of truth. Do not introduce features outside its scope.**

---

## 2. Mandatory Development Rules

Before implementing or modifying anything:

1. Read the relevant existing code.
2. Understand the current architecture and dependencies.
3. Check the PRD requirements.
4. Make the smallest reasonable change.
5. Run relevant tests after implementation.
6. Report what changed and whether tests passed.

Rules:
- Do not rewrite working code without a clear reason.
- Do not create unnecessary abstractions.
- Do not duplicate business logic.
- Do not use placeholder implementations for required features.
- Do not silently ignore errors.
- Do not claim a feature or test is complete without verifying it.
- Do not install unnecessary packages.
- Do not modify unrelated files.
- Keep implementation consistent with Laravel conventions.

If a requirement is ambiguous, prefer the simplest implementation that satisfies the PRD.

---

## 3. Technology and Architecture

### Backend
- Use Laravel conventions.
- Use Eloquent ORM for database operations.
- Use Form Requests or appropriate Laravel validation.
- Use policies or Spatie permissions for authorization.
- Use database transactions when multiple related database operations require atomicity.
- Use named routes where practical.
- Keep controllers and Livewire components focused.

### Frontend
- Use Livewire 4 for interactive application components.
- Use Tailwind CSS 4 for styling.
- Use Vite for asset compilation.
- Use Alpine.js only when lightweight client-side interaction is needed.
- Do not install Bootstrap or jQuery unless explicitly required.

### Database
- Use MySQL or MariaDB.
- Use migrations for all schema changes.
- Use foreign keys and appropriate indexes.
- Use seeders for initial application data.
- Never rely on manually inserting required records into the database.

---

## 4. Project Scope

### Required Features

1. Authentication / login.
2. Admin and Viewer roles.
3. Equipment category management through seeded data.
4. Equipment listing.
5. Create equipment.
6. Edit equipment.
7. Delete equipment with confirmation.
8. REST API for equipment listing.
9. Backend authorization.
10. Automated tests.

### Equipment Fields

| Field | Requirement |
|---|---|
| code | Required, unique |
| name | Required |
| category_id | Required, valid category |
| status | Active or inactive |

### Out of Scope

Do not implement these unless explicitly requested:
- User registration.
- Forgot password.
- Search.
- Filtering.
- Pagination beyond what is necessary for the required listing.
- External API integrations.
- Dashboard analytics.
- Additional business modules.
- Role and permission management UI.

Keep the application focused on the assessment.

---

## 5. RBAC and Authorization

Use `spatie/laravel-permission`.

Use the `HasRoles` trait in the User model.

### Roles

**Admin**
- `equipment.view`
- `equipment.create`
- `equipment.update`
- `equipment.delete`

**Viewer**
- `equipment.view`

### Permission Rules

- Admin can view, create, update, and delete equipment.
- Viewer can only view equipment.
- Every protected operation must be authorized on the backend.
- Hiding buttons in the frontend is not sufficient security.
- Livewire actions must perform authorization checks server-side.
- API endpoints must require authentication and the appropriate permission.
- Unauthorized operations must be rejected with the appropriate HTTP response.

Use seeded roles and permissions. Do not build a dynamic role-management interface.

---

## 6. Equipment CRUD Rules

### Create
- Validate all required fields.
- Reject duplicate equipment codes.
- Validate that the selected category exists.
- Validate status against allowed values.
- Only users with `equipment.create` may create records.

### Update
- Validate all required fields.
- Equipment code must remain unique.
- Updating a record without changing its existing code must succeed.
- Use the current record ID in the unique validation rule.
- Only users with `equipment.update` may update records.

### Delete
- Only users with `equipment.delete` may delete records.
- Require user confirmation before deletion.
- Handle errors appropriately.

### General
- Do not trust frontend validation alone.
- Always validate data on the server.
- Display useful validation and operation feedback.
- Prevent mass-assignment vulnerabilities.

---

## 7. REST API Requirements

Required endpoint:

`GET /api/equipments`

Response format: JSON.

Rules:
- The endpoint must require authentication.
- Only users with `equipment.view` may access it.
- Unauthenticated requests must return HTTP 401 JSON, not an HTML login redirect.
- Unauthorized requests must return HTTP 403 JSON.
- Return equipment data with the relevant category information.
- Use appropriate HTTP status codes.
- Do not expose unnecessary user or internal data.

### Session Authentication

The application uses Laravel session authentication.

Ensure the API listing endpoint is configured to recognize the authenticated browser session. Do not assume that a default stateless API route automatically supports session authentication.

A session-aware route under the `web` middleware with an `/api` URL prefix is acceptable, provided the endpoint returns the required JSON responses.

Frontend requests must use same-origin credentials where needed.

### Important Listing Requirement

The equipment listing page **must retrieve its data through an HTTP request to the REST API endpoint**.

Do not replace this requirement with:
- Direct Eloquent queries inside the listing component.
- Direct database access from the frontend.
- Hardcoded equipment data.

Use Fetch API or another suitable HTTP client to consume the endpoint.

Handle:
- Loading state.
- Empty state.
- Request failure.
- Successful response.

---

## 8. Livewire Guidelines

- Use Livewire 4 conventions and APIs.
- Keep components focused on their respective responsibilities.
- Validate input inside server-side actions.
- Authorize every protected action.
- Do not trust public component properties as secure data.
- Re-query records from the database when necessary.
- Prevent unauthorized users from triggering actions manually.
- Use appropriate loading indicators.
- Display validation errors clearly.
- Avoid unnecessary component nesting and excessive requests.

The listing component must comply with the REST API requirement in Section 7.

---

## 9. UI / UX Guidelines

Create a clean, professional, responsive admin interface.

### Design Principles
- Simple and consistent layout.
- Clear navigation.
- Readable typography.
- Consistent spacing.
- Proper button hierarchy.
- Responsive desktop and mobile layouts.
- Accessible labels and form controls.

### Required UI States
- Loading.
- Empty listing.
- Validation errors.
- Successful create/update/delete feedback.
- API request failure.
- Delete confirmation.

### Role-Based UI
- Admin sees available CRUD actions.
- Viewer only sees read-only information.
- Do not rely on UI visibility for authorization.

Do not add unnecessary animations, decorative elements, or complex dashboards.

---

## 10. Database and Seeder Guidelines

Create appropriate migrations for:
- Users.
- Equipment categories.
- Equipment.
- Spatie roles and permissions tables.

Equipment categories must be seeded.

Create initial demo accounts:
- Admin account.
- Viewer account.

Seed:
- Required roles.
- Required permissions.
- Role-permission assignments.
- Equipment categories.
- Demo users.

Seeder requirements:
- Use `updateOrCreate`, `firstOrCreate`, or equivalent safe approaches where appropriate.
- Avoid creating duplicate records when seeders run repeatedly.
- Do not hardcode production credentials.
- Document demo credentials in README for local assessment use.

---

## 11. Testing Requirements

Use Pest or PHPUnit, consistent with the existing project setup.

The following tests are mandatory.

### Test 1: Viewer Cannot Modify Equipment
Verify that a Viewer cannot:
- Create equipment.
- Update equipment.
- Delete equipment.

Test backend authorization, not just frontend button visibility.

### Test 2: Duplicate Equipment Code Rejected
Verify that:
- Creating equipment with an existing code fails validation.
- The database does not receive a duplicate record.

### Test 3: Update Without Changing Code
Verify that:
- An existing equipment record can be updated.
- Its existing code can remain unchanged.
- The update succeeds.

### Additional Recommended Tests
- Unauthenticated users cannot access protected pages or API endpoints.
- Viewer can access equipment listing.
- Admin can perform CRUD operations.
- Invalid category is rejected.
- Invalid status is rejected.
- API returns JSON with the expected structure.

### Testing Rules
- Run tests after relevant changes.
- Fix failing tests before considering the task complete.
- Never remove or weaken a test simply to make the test suite pass.
- Report the actual test result.

---

## 12. Security Requirements

Always consider:
- Authentication.
- Authorization.
- CSRF protection.
- Server-side validation.
- SQL injection prevention.
- XSS prevention.
- Mass assignment protection.
- Secure session handling.
- Safe error messages.
- Protection against unauthorized Livewire actions.

Never:
- Trust client-submitted role or permission values.
- Expose credentials in source code.
- Disable security middleware to bypass an issue.
- Return sensitive internal exception details to users.

---

## 13. Code Quality

Follow these principles:
- Use clear naming.
- Keep methods small and readable.
- Avoid duplicated logic.
- Use Laravel conventions.
- Keep database operations consistent.
- Avoid unnecessary packages and dependencies.
- Remove unused code and imports.
- Keep configuration in the appropriate config or environment files.
- Do not commit `.env`, credentials, cache, or generated sensitive files.

Do not over-engineer this assessment.

---

## 14. Git and Documentation

Use meaningful, incremental commits.

Suggested commit sequence:
1. `chore: initialize Laravel project`
2. `feat: configure authentication and RBAC`
3. `feat: add equipment and category database`
4. `feat: implement equipment CRUD`
5. `feat: add equipment listing API`
6. `feat: implement responsive Livewire interface`
7. `test: add equipment authorization and validation tests`
8. `docs: add project README`

README must explain:
- Project overview.
- Technology stack.
- Installation steps.
- Environment configuration.
- Database migration and seeding.
- Running the application.
- Running automated tests.
- Demo login credentials.
- API endpoint and authentication behavior.

Do not commit secrets or real user credentials.

---

## 15. Definition of Done

The project is complete only when all applicable items below are verified.

- [ ] Application installs successfully.
- [ ] Database migrations run successfully.
- [ ] Seeders run successfully.
- [ ] Admin can log in.
- [ ] Viewer can log in.
- [ ] Admin can view equipment.
- [ ] Admin can create equipment.
- [ ] Admin can update equipment.
- [ ] Admin can delete equipment.
- [ ] Viewer can only view equipment.
- [ ] Backend authorization is enforced.
- [ ] Duplicate equipment code is rejected.
- [ ] Updating without changing the code succeeds.
- [ ] API endpoint returns the expected JSON.
- [ ] Unauthenticated API requests return HTTP 401 JSON.
- [ ] Listing retrieves data through an HTTP request to the API.
- [ ] Loading, empty, error, and success states work.
- [ ] Desktop layout works.
- [ ] Mobile layout works.
- [ ] Mandatory automated tests pass.
- [ ] README is complete.
- [ ] No unnecessary features have been added.

---

## 16. Final Instructions to AI Agents

Prioritize the assessment requirements over personal coding preferences.

Before finishing any task:
1. Summarize the implementation.
2. List the files created or modified.
3. Report tests executed and their actual results.
4. Mention any unresolved issues.
5. Confirm whether the relevant PRD requirements are satisfied.

**Do not mark work as complete if it has not been tested.**

**Do not expand the project beyond the approved PRD without explicit approval.**

---

## 17. Project-Specific Technical Decisions

- API routes: `routes/api.php`, mounted in `bootstrap/app.php` under `web` + `/api` (session auth); all `api/*` errors use the JSON envelope rendered there.
- Authorize via `EquipmentPolicy` in `mount()` and again in every mutating Livewire action; never check role names.
- Equipment validation rules live only in `App\Livewire\Forms\EquipmentForm`.
- `Equipment\Index` must not query equipment for display; rows come from `fetch()` to `GET /api/equipments`.
- Tests: PHPUnit on SQLite in-memory with `withoutVite()`; helpers `admin()` / `viewer()` in `tests/TestCase.php`.
- UI copy in Indonesian; code and commits in English. Never commit `vendor/`, `.env`, `public/build`.
