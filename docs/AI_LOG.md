## ERD critique: Dec 18, 2026

**Tool:** Claude Opus 5.5 and Gemini Hydrogen
**What we asked:** Review our database ERD (dbdiagram.io) for a KPC news, events and results site.

### Round 1

| Finding                                                  | Decision | Reason                                                         |
| -------------------------------------------------------- | -------- | -------------------------------------------------------------- |
| `post_tag` Refs were swapped                             | Accepted | Each FK must point to the table it's named after               |
| Missing Refs for athletes/sports and athlete_event       | Accepted | Diagram didn't show the second many-to-many                    |
| `image` / `image_alt` were on users instead of posts     | Accepted | Our mistake while editing                                      |
| Translatable text should be `json`                       | Accepted | spatie/laravel-translatable stores all languages in one column |
| `medal` as nullable enum, `position` as nullable integer | Accepted | Not every athlete places or wins                               |

### Round 3

| Finding                                                | Decision | Reason                                                 |
| ------------------------------------------------------ | -------- | ------------------------------------------------------ |
| Composite keys need an `indexes { (a, b) [pk] }` block | Accepted | Two separate `[pk]` markers don't make a composite key |

**Result:** `docs/erd.png`

---
