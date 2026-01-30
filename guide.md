# Guide to SSS Online Form - index.html

This guide explains the syntax and structure of the SSS Personal Record Form (index.html) file, divided into logical sections.

---

## Part 0: Languages used in this project

- **PHP** — Server-side code. Examples: `process.php` (line 1), `read.php` (line 1), `create.php` (line 1), `update.php` (line 1), `delete.php` (line 1), `view_detail.php` (line 1), `process_crud.php` (line 1), `config.php` (line 1). Look for `<?php` at the top of these files.
- **HTML** — Markup for pages and forms. Examples: `index.html` (line 1 `<!DOCTYPE html>`), `form.php` (line 5 `<!DOCTYPE html>`).
- **JavaScript** — Client-side scripts for form behavior. Examples: `index.html` (lines 11-12), `form.php` (lines 13-14), `create.php` (lines 14-15), `update.php` (lines 41-42). Look for `<script>` blocks and `document.addEventListener`.
- **CSS** — Styling rules in `style.css`. Linked from `index.html` (line 7) and other pages (e.g., `read.php` line 66).
- **SQL** — Database schema and queries. See `database.sql` for `CREATE DATABASE` (line 2) and `CREATE TABLE` statements (lines 6, 44, 66, 89, 106, 124, 151).

> These references point to where each language is used in the repository (file names followed by line numbers).

## Part 1: Document Structure and Meta Tags 

### Syntax: `<!DOCTYPE html>`
- **DOCTYPE**: Declaration that defines the document type as HTML5
- **Function**: Tells the browser which version of HTML the page is written in

### Syntax: `<html lang="en">`
- **html**: Root element of the HTML document
- **lang="en"**: Attribute specifying the language as English
- **Function**: Contains all other HTML elements and sets the primary language

### Syntax: `<meta charset="UTF-8">`
- **meta**: Defines metadata about the HTML document
- **charset="UTF-8"**: Specifies character encoding
- **Function**: Ensures proper display of international characters

### Syntax: `<meta name="viewport" content="width=device-width, initial-scale=1.0">`
- **name="viewport"**: Defines viewport properties for responsive design
- **content**: Sets width to device width and initial zoom level
- **Function**: Makes the webpage responsive across different devices

### Syntax: `<link rel="stylesheet" href="style.css">`
- **link**: Links external resources to the HTML document
- **rel="stylesheet"**: Specifies the relationship as a stylesheet
- **href="style.css"**: Path to the CSS file
- **Function**: Imports styling rules from an external CSS file

## Part 2: JavaScript Event Handling

### Syntax: `document.addEventListener('DOMContentLoaded', function () {})`
- **document**: Represents the HTML document
- **addEventListener**: Method to attach event handlers
- **'DOMContentLoaded'**: Event fired when HTML document is completely loaded
- **Function**: Executes code when the DOM is ready
- **Function**: Waits for the page to load before executing JavaScript code

### Syntax: `const form = document.getElementById('sssForm');`
- **const**: Declares a constant variable
- **document.getElementById()**: Method to get an element by its ID
- **'sssForm'**: The ID of the form element
- **Function**: Gets a reference to the form element for manipulation

### Syntax: `sameAsHome.addEventListener('change', function () {})`
- **addEventListener**: Attaches an event handler to an element
- **'change'**: Event triggered when input value changes
- **Function**: Executes code when the checkbox state changes
- **Function**: Responds to user interaction with the "Same as Home Address" checkbox

### Syntax: `this.checked`
- **this**: Refers to the current element (the checkbox)
- **checked**: Property indicating if the checkbox is checked
- **Function**: Checks if the checkbox is currently selected

### Syntax: `homeAddressGroup.style.opacity = '0.5';`
- **homeAddressGroup**: Reference to the div containing home address fields
- **style**: Accesses the inline CSS styles
- **opacity**: CSS property controlling transparency
- **Function**: Makes the home address group semi-transparent when disabled

### Syntax: `homeAddressGroup.style.pointerEvents = 'none';`
- **pointerEvents**: CSS property controlling mouse interactions
- **'none'**: Value disabling all mouse events
- **Function**: Prevents clicking on the home address fields when disabled

### Syntax: `form.addEventListener('submit', function () {})`
- **'submit'**: Event triggered when form is submitted
- **Function**: Executes code before form submission
- **Function**: Allows processing data before sending to server

### Syntax: `form.querySelectorAll('input[type="text"], textarea')`
- **querySelectorAll**: Method to select multiple elements
- **'input[type="text"], textarea'**: CSS selector for text inputs and textareas
- **Function**: Selects all text input fields and text areas in the form

### Syntax: `el.value = el.value.toUpperCase();`
- **el.value**: The current value of the input element
- **toUpperCase()**: Method converting text to uppercase
- **Function**: Converts all text input values to uppercase before submission

### Syntax: `resetBtn.addEventListener('click', function () {})`
- **'click'**: Event triggered when button is clicked
- **Function**: Executes code when reset button is clicked
- **Function**: Handles the reset button functionality

### Syntax: `confirm('Reset form?')`
- **confirm()**: Shows a confirmation dialog box
- **'Reset form?'**: Message displayed in the dialog
- **Function**: Asks user for confirmation before resetting the form

### Syntax: `form.reset()`
- **reset()**: Method resetting all form fields to default values
- **Function**: Clears all form data and resets to initial state

## Part 3: HTML Form Elements

### Syntax: `<form id="sssForm" action="process.php" method="POST">`
- **form**: Container for form elements
- **id="sssForm"**: Unique identifier for the form
- **action="process.php"**: Destination URL for form submission
- **method="POST"**: HTTP method for sending form data
- **Function**: Creates a form that sends data to process.php using POST method

### Syntax: `<input type="text" name="last_name" placeholder="Last Name" required>`
- **input**: Form control element
- **type="text"**: Specifies input as text field
- **name="last_name"**: Name attribute for server-side processing
- **placeholder**: Hint text displayed in empty field
- **required**: Attribute making field mandatory
- **Function**: Creates a required text input for last name

### Syntax: `<input type="date" name="dob" required>`
- **type="date"**: Creates a date picker input
- **name="dob"**: Name attribute for date of birth
- **required**: Makes the field mandatory
- **Function**: Allows user to select a date for date of birth

### Syntax: `<label><input type="radio" name="sex" value="Male" required> Male</label>`
- **label**: Associates text with an input element
- **type="radio"**: Creates a radio button for single selection
- **name="sex"**: Groups radio buttons together
- **value="Male"**: Value sent when selected
- **required**: Makes selection mandatory
- **Function**: Creates a radio button for selecting gender

### Syntax: `<textarea name="place_of_birth" placeholder="Place of Birth" required></textarea>`
- **textarea**: Multi-line text input element
- **name**: Attribute for server-side processing
- **placeholder**: Hint text in empty field
- **required**: Makes field mandatory
- **Function**: Creates a text area for entering place of birth

### Syntax: `<input type="checkbox" id="sameAsHomeAddress" name="same_as_home_address" value="1">`
- **type="checkbox"**: Creates a checkbox for multiple selections
- **id**: Unique identifier for the element
- **name**: Attribute for server-side processing
- **value**: Value sent when checked
- **Function**: Creates a checkbox that controls address section visibility

### Syntax: `<select name="child1_relationship">`
- **select**: Dropdown selection element
- **name**: Attribute for server-side processing
- **Function**: Creates a dropdown menu for selecting child relationship

### Syntax: `<option value="Child">Child</option>`
- **option**: Individual option within a select element
- **value**: Value sent when option is selected
- **Function**: Provides an option in the dropdown menu

### Syntax: `<button type="button" id="resetBtn">Reset</button>`
- **button**: Clickable button element
- **type="button"**: Button that doesn't submit form
- **id**: Unique identifier for the button
- **Function**: Creates a reset button that clears the form

### Syntax: `<button type="submit">Submit Application</button>`
- **type="submit"**: Button that submits the form
- **Function**: Creates a button that sends form data to the server

## Part 4: CSS Styling Integration

### Syntax: `<div class="container">`
- **div**: Generic container element
- **class="container"**: Assigns CSS class for styling
- **Function**: Groups content within a styled container

### Syntax: `<h1>SSS Personal Record Form</h1>`
- **h1**: Top-level heading element
- **Function**: Displays the main title of the form

### Syntax: `<p>Social Security System | Republic of the Philippines</p>`
- **p**: Paragraph element
- **Function**: Displays subtitle information about the organization

## Part 5: Form Organization Sections

### Syntax: `<!-- PERSONAL INFO -->`
- **Comment**: HTML comment for code organization
- **Function**: Marks the beginning of the personal information section

### Syntax: `<!-- ADDRESS -->`
- **Comment**: HTML comment for code organization
- **Function**: Marks the beginning of the address section

### Syntax: `<!-- CONTACT -->`
- **Comment**: HTML comment for code organization
- **Function**: Marks the beginning of the contact information section

### Syntax: `<!-- PARENTS -->`
- **Comment**: HTML comment for code organization
- **Function**: Marks the beginning of the parents information section

### Syntax: `<!-- SPOUSE -->`
- **Comment**: HTML comment for code organization
- **Function**: Marks the beginning of the spouse information section

### Syntax: `<!-- CHILD -->`
- **Comment**: HTML comment for code organization
- **Function**: Marks the beginning of the child information section

### Syntax: `<!-- EMPLOYMENT -->`
- **Comment**: HTML comment for code organization
- **Function**: Marks the beginning of the employment information section

### Syntax: `<!-- CERTIFICATION -->`
- **Comment**: HTML comment for code organization
- **Function**: Marks the beginning of the certification section

### Syntax: `<!-- ACTIONS -->`
- **Comment**: HTML comment for code organization
- **Function**: Marks the beginning of the action buttons section

## Part 6: Special Attributes and Features

### Syntax: `required`
- **required**: HTML5 attribute making input mandatory
- **Function**: Prevents form submission if field is empty

### Syntax: `placeholder="Last Name"`
- **placeholder**: Hint text displayed in empty input field
- **Function**: Provides guidance to users about expected input

### Syntax: `name="last_name"`
- **name**: Identifies the input when submitting form data
- **Function**: Server-side reference for the input value

### Syntax: `value="PHILIPPINES"`
- **value**: Pre-filled value in the input field
- **Function**: Automatically fills the country field with "PHILIPPINES"

### Syntax: `type="email"`
- **type="email"**: Input type with email validation
- **Function**: Validates email format before form submission

### Syntax: `id="homeAddressGroup"`
- **id**: Unique identifier for the element
- **Function**: Allows JavaScript and CSS to target this specific element

================================

## Part 7: Form Validation and Error Handling

### Process Flow
1. User submits form from `index.html` to `process.php`
2. `process.php` validates all input data
3. If validation fails, errors are stored in `$_SESSION['error']`
4. User is redirected back to the form page to display errors

### Validation Types Implemented

#### Required Field Validation
- Checks if required fields are empty
- Example: `last_name`, `first_name`, `dob`, `sex`, `civil_status`, etc.

#### Email Format Validation
- Uses PHP's `FILTER_VALIDATE_EMAIL` to validate email format
- Error message: "Invalid email format."

#### Philippine Mobile Number Validation
- Uses regex pattern `/^(09|639)\d{9}$/` to validate Philippine mobile numbers
- Accepts formats like 09xxxxxxxxx or 639xxxxxxxxx
- Error message: "Invalid Philippine mobile number."

#### Custom Error Messages
- Each validation failure adds a specific error message to the `$errors` array
- Multiple errors are joined with `<br>` tags for HTML display

### Error Display Mechanism
- Errors are stored in `$_SESSION['error']` before redirecting
- The form page should retrieve and display these errors to the user
- Note: Current setup redirects to `form.php` but project contains `index.html`

### Security Measures
- All input values are cleaned using `mysqli_real_escape_string()` to prevent SQL injection
- Text values are converted to uppercase when specified with the `upper` parameter
- Email values are converted to lowercase