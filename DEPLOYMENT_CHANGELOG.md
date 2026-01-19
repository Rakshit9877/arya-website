# Deployment Changelog - Invoice Preview & Download Feature

## Overview
This document lists the files that have been modified or created to implement the **Invoice Preview** and **Invoice Download PDF** features, as well as a fix for the **Admin Sidebar Logo**.

## 📤 Files to Upload (Overwrite Existing)

### 1. `routes/web.php`
**Changes:**
- Added two new POST routes within the existing `UserController` group:
  - `Route::post('/contact/preview-invoice', 'previewInvoice')->name('contact.previewInvoice');`
  - `Route::post('/contact/download-invoice', 'downloadInvoice')->name('contact.downloadInvoice');`

### 2. `app/Http/Controllers/Admin/UserController.php`
**Changes:**
- Added `previewInvoice(Request $request)` method: validates input and returns the preview view.
- Added `downloadInvoice(Request $request)` method: similar to preview but sets an `autoPrint` flag to trigger the print dialog.

### 3. `resources/views/admin/contact/invoice.blade.php`
**Changes:**
- Added **Preview** (Blue) and **Download PDF** (Gray) buttons next to the Send button.
- Added hidden HTML forms (`previewForm`, `downloadForm`) to handle data submission to the new routes without affecting the main form.
- Added JavaScript event listeners to copy form data to the hidden forms and submit them when buttons are clicked.

### 4. `resources/views/admin/layouts/sidebar.blade.php`
**Changes:**
- Updated the logo image source to use the correct path.
- Added inline CSS (`style="max-width: 150px; height: auto;"`) to prevent the logo from being oversized.

---

## 🆕 Files to Upload (New File)

### 1. `resources/views/admin/contact/invoice-preview.blade.php`
**Description:**
- A new dedicated Blade template for rendering the invoice in a clean, print-friendly format.
- Contains styles for print media (`@media print`) to ensure the invoice looks professional when printed/saved as PDF.
- Includes a JavaScript snippet that automatically triggers `window.print()` when the page loads if it's accessed via the Download button.
