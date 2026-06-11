# Form Builder UI — Frontend Assignment

A fully functional drag-and-drop Form Builder built on top of a Laravel 8 project. Users can visually construct HTML forms by dragging field types from a right-side panel onto a canvas, configure each field, reorder them, and export the form schema as JSON.

---

## Setup Steps

### Requirements
- PHP 8.1+
- Composer

### Installation

```bash
# 1. Clone the repository
git clone <your-repo-url>
cd "Frontend UI Dev Assigment"

# 2. Install PHP dependencies
composer install --ignore-platform-reqs

# 3. Set up environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Start the server
php artisan serve
```

Then open **http://localhost:8000** in your browser.

> No database setup, npm build, or extra configuration required.

---

## Drag-and-Drop Library Choice

**Vanilla HTML5 Drag and Drop API** — no external library used.

### Rationale
- The assignment required justifying the DnD library choice. Native HTML5 DnD is the most appropriate choice here because:
  - Zero dependencies — no npm, no build step, works directly in Blade
  - Sufficient for the required interactions: palette → canvas drop and within-canvas reorder
  - Keeps the codebase minimal and maintainable
  - Libraries like SortableJS or dragula add value at scale but introduce unnecessary overhead for a single-page form builder with no framework

---

## Assumptions Made

- **Settings tab** is non-functional by design — the spec explicitly states "Only the Form Editor tab needs to be functional"
- **File Upload field** shows a styled preview placeholder on the canvas — browser security intentionally prevents programmatic interaction with file inputs outside a real form submission context
- **Canvas preview inputs** are interactive (typeable) for a better UX demonstration, but the canvas is a builder preview, not a live form
- **No backend/API calls** — form schema is output via the Next button JSON modal only
- **LocalStorage** is used for persistence — form state survives page refresh within the same browser

---

## Features Implemented

### Core
- Drag fields from right panel onto canvas
- All 18 field types supported (Text, Textarea, Number, Email, Phone, Date, File, Hidden, Dropdown, Radio, Checkboxes, Title, Description, New Line, Page Break, State, City, State & City)
- Empty state on canvas until first field is dropped
- Placed fields render as preview cards in correct order

### Field Actions
- **Edit** — opens Field Options panel for that field
- **Duplicate** — inserts a copy directly below
- **Delete** — inline confirmation before removal

### Field Options Panel
- Label, Placeholder, Min/Max characters, Default value, CSS Class, Required toggle
- Options list (add/remove rows) for Dropdown, Radio, Checkboxes
- All changes reflect live on the canvas

### Bonus Features
- Undo / Redo via Ctrl+Z / Ctrl+Y
- LocalStorage persistence across page refreshes
- Delete confirmation inline toast
- Drag-over blue border visual feedback on canvas

---

## Sample JSON Output

This is a sample of what the **Next** button produces:

```json
{
  "title": "Untitled Form",
  "fields": [
    {
      "type": "file",
      "label": "File Upload",
      "placeholder": "",
      "cssClass": "",
      "required": false,
      "options": [],
      "min": "",
      "max": "",
      "defaultValue": ""
    },
    {
      "type": "number",
      "label": "Number Input",
      "placeholder": "",
      "cssClass": "",
      "required": false,
      "options": [],
      "min": "",
      "max": "",
      "defaultValue": ""
    },
    {
      "type": "number",
      "label": "Number Input",
      "placeholder": "",
      "cssClass": "",
      "required": false,
      "options": [],
      "min": "",
      "max": "",
      "defaultValue": ""
    },
    {
      "type": "title",
      "label": "Title",
      "placeholder": "",
      "cssClass": "",
      "required": false,
      "options": [],
      "min": "",
      "max": "",
      "defaultValue": ""
    },
    {
      "type": "newline",
      "label": "New Line",
      "placeholder": "",
      "cssClass": "",
      "required": false,
      "options": [],
      "min": "",
      "max": "",
      "defaultValue": ""
    },
    {
      "type": "dropdown",
      "label": "Dropdown",
      "placeholder": "",
      "cssClass": "",
      "required": false,
      "options": [
        "Option 1",
        "Option 2",
        "Option 3"
      ],
      "min": "",
      "max": "",
      "defaultValue": ""
    }
  ]
}
```

---

## Project Structure

```
resources/views/
├── layouts/
│   └── admin.blade.php        # Base layout
├── includes/
│   ├── navigation.blade.php   # Sidebar nav
│   ├── css.blade.php          # CSS includes
│   └── js.blade.php           # JS includes
└── form.blade.php             # Form Builder UI (main file)
```

All form builder logic — HTML structure, CSS, and JavaScript — lives in `resources/views/form.blade.php` as a single self-contained Blade component.
