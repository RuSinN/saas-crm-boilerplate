# TASK

## ID

TODO-002

## Title

Bootstrap Vue 3 frontend

## Goal

Initialize the Vue 3 frontend with a scalable and modular structure ready to integrate with the backend API.

## Requirements

### Core

* Vue 3 + Vite
* Vue Router
* Pinia

### UI

* Use Bootstrap 5 (installed via npm)
* Import Bootstrap CSS and JS in main.js:

  * import 'bootstrap/dist/css/bootstrap.min.css'
  * import 'bootstrap'
* Do NOT use Tailwind

### Architecture

* Organize frontend by modules/features
* Create base structure:

src/
├── modules/
├── router/
├── stores/
├── services/
├── layouts/
├── components/
├── pages/

### Modules to prepare

* auth
* users
* customers
* contacts

### Layout

* Create a main authenticated layout using Bootstrap:

  * sidebar (simple vertical navigation)
  * topbar (Bootstrap navbar)
  * main content area

### Pages (placeholders only)

* login
* dashboard
* users
* customers
* contacts

### API Layer

* Create a centralized API client (axios or fetch wrapper)
* Prepare structure to handle JWT authentication later

### Technical rules

* Use Composition API
* Keep components small and reusable
* Do not include business logic inside components
* Keep logic in services or stores
* Do not introduce additional UI libraries beyond Bootstrap
* Do not overengineer

## Deliverables

* Vue app running
* Modular folder structure
* Base layout implemented
* Placeholder pages created
* API service structure ready

## Acceptance Criteria

* App loads correctly
* Navigation works between pages
* Layout is visible (sidebar + topbar)
* Project structure follows modular approach
* Bootstrap is correctly applied
