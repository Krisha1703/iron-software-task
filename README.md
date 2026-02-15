**Full-Stack Web Developer (Frontend-Focused & QA/QC) Challenge**

---

## Project Overview

This project is a conversion of the provided Figma design into a production-ready, responsive webpage implemented using **CodeIgniter 4**.

### Figma Design Link: 
https://www.figma.com/file/rnqGoCJqAd7lPrPgYwkEmT/Test-Design?node-id=0%3A1&t=MvcfTYC4OogclTHU-1

The goal of this task was to:

* Convert the Figma design into a pixel-perfect layout
* Use Bootstrap (latest version) with clean, modular custom CSS
* Ensure responsive behavior across all screen sizes
* Implement the template inside a CodeIgniter project
* Demonstrate routing and pass dynamic data using a JSON file
* Follow MVC best practices and clean folder structure
* Optimize for accessibility, SEO, and Core Web Vitals
* Provide a detailed QA validation report

---

## Technology Stack

* PHP 8.2+
* CodeIgniter 4
* HTML5 (Semantic Markup)
* CSS3 (Modular Structure)
* Bootstrap 5 (latest version)
* JavaScript (minimal usage, only where required)
* JSON (used as a simulated dynamic data source)
* Google Lighthouse (QA & performance testing)

---

## Implementation Details

### 1. Frontend Development

* Pixel-perfect alignment with the Figma design
* Bootstrap grid system used for layout
* Custom modular CSS organized by sections
* Fully responsive behavior (mobile-first adaptation)
* Dropdown navigation implemented correctly
* Clean and semantic HTML structure

---

### 2. CodeIgniter Integration

The project follows CodeIgniter’s MVC architecture:

```
app/
 ├── Controllers/
 │    └── Home.php
 ├── Views/
 │    ├── layout/
 │    │    ├── header.php
 │    │    ├── hero.php
 │    │    ├── first-section.php
 │    │    ├── second-section.php
 │    │    ├── third-section.php
 │    │    └── footer.php
 │    └── home.php
 └── Config/

data/
 └── content.json

public/
 ├── assets/
 │    ├── css/
 │    ├── js/
 │    ├── images/
 │    └── fonts/
 └── index.php

```

### Key Points

* Basic routing implemented via `Routes.php`
* Controller reads data from a JSON file
* Data is passed to views dynamically
* Views remain presentation-focused
* Assets are properly organized in the `public` directory

---

## JSON Data Usage

A JSON file is used as a simulated data source to demonstrate dynamic content handling.

Example use cases:

* Section headings
* Text blocks
* Tags or feature lists

The controller loads and decodes the JSON file and passes it to the view.

This demonstrates separation of concerns and clean MVC architecture.

---

## Responsiveness Strategy

Since no mobile design was provided:

* Layout adapts using Bootstrap breakpoints
* Content stacks appropriately on smaller screens
* Navigation collapses correctly
* Images scale proportionally
* No horizontal scrolling issues

Tested on:

* Mobile (320px+)
* Tablet (768px+)
* Desktop (1200px+)

---

## Accessibility Considerations

* Semantic HTML elements used
* Logical heading hierarchy (H1–H3)
* Alt attributes for all images
* Keyboard navigation supported
* ARIA attributes used where necessary
* Adequate color contrast maintained

---

## SEO Implementation

* Proper page title and meta description
* Clean heading structure
* Descriptive alt attributes
* Structured and semantic markup
* Optimized for search engine readability

---

## Core Web Vitals & Performance

Performance optimizations applied:

* Optimized image sizes
* Width/height defined to prevent layout shift (CLS)
* Minimal JavaScript usage
* Efficient Bootstrap usage
* No unnecessary libraries
* Lighthouse testing performed

---

## QA & Testing

A detailed QA Checklist document is included covering:

* Pixel alignment vs Figma
* Typography validation
* Responsiveness testing
* Cross-browser compatibility
* Accessibility validation
* SEO verification
* Core Web Vitals analysis
* Lighthouse audit results

---

## Installation & Setup Instructions

### 1. Clone or Download the Project

```
git clone <repository-url>
```

or download the ZIP file.

---

### 2. Install Dependencies

Make sure Composer is installed, then run:

```
composer install
```

---

### 3. Configure Environment

Copy:

```
env
```

to:

```
.env
```

Update the following:

```
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
```

No database configuration is required unless extended.

---

### 4. Run Locally

From the project root:

```
php spark serve
```

Open:

```
http://localhost:8080
```

---


## Conclusion

This project demonstrates:

* Strong frontend precision
* Clean and maintainable code structure
* Proper MVC implementation within CodeIgniter
* Performance-conscious development
* Professional QA validation practices

The application meets production-quality standards and aligns with the requirements outlined in the challenge.

---