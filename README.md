
---


## How to Run This Project Locally

This project uses PHP for structure and rendering.  
Since PHP is a server-side language, a local server is required to run the site.

### Steps

1. Install **XAMPP** on your system.
2. Start **Apache** from the XAMPP control panel.
3. Copy the project folder (`StanV`) into: xamp/htdocs
4. Open your browser and visit: " localhost/StanV "


The website will now run on your local machine using the XAMPP local server.



## Architecture Explanation

### index.php
Acts as the main entry file.  
It loads the header, footer, and all page sections in sequence.

---

### includes/
Contains reusable global files:
- `header.php` for navigation and header layout
- `footer.php` for footer layout
- `functions.php` for helper functions such as paths and JSON loaders

---

### sections/
Each homepage section is isolated into its own file:
- Hero
- Services
- Comparison
- Process
- Projects
- Stats
- Testimonials

This keeps the layout modular and easy to maintain.

---

### components/
Reusable UI parts such as cards and blocks.  
Used inside sections to avoid repetition and keep code clean.

---

### data/
All dynamic content is stored in JSON files:
- Services
- Statistics
- Testimonials
- Comparisons
- Process steps


---

## Responsive Design

- Fully responsive layout
- Mobile-first approach
- Custom mobile navigation with hamburger menu
- No dependency on Bootstrap grid

---

## Summary

- Raw HTML, CSS, and JavaScript
- PHP used only for structure and rendering
- JSON-based content management
- Modular and scalable architecture
- Easy to migrate to WordPress or modern frameworks


## WordPress Development Approach

This project follows the same structure commonly used in WordPress development:

- JSON data works similar to ACF or custom fields
- Components work like template parts
- Sections map directly to WordPress page sections


---