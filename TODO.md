# TODO for Courrier Management System

## Current Task: Fix empty list in "Courriers par Direction"

### Steps:
1. [x] Understand the issue: List is empty due to incorrect direction filtering in list_par_direction method.
2. [x] Read CourrierController.php to analyze the query and joins.
3. [x] Verify database schema for user and direction tables.
4. [x] Identify that user.direction stores ID as string (e.g., "1"), matching direction.iddirection (int).
5. [x] Plan edit: Change filter to $db->where("user.direction", get_active_user('direction')); and remove unnecessary direction JOIN.
6. [] Edit app/controllers/CourrierController.php to update the WHERE clause and remove JOIN.
7. [] Test the page to confirm records appear (e.g., 3 for Pape Alioune Sarr).
8. [] Update TODO.md with completion status.
9. [] Attempt completion.

### Dependent Files:
- app/controllers/CourrierController.php

### Followup:
- Reload /courrier/list_par_direction and verify data.
- If still empty, investigate user direction value or imputation data.
