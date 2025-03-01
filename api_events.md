# jTable API Reference - Events

## Events

- [closeRequested](#event-closerequested)
- [formClosed](#event-formclosed)
- [formCreated](#event-formcreated)
- [formSubmitting](#event-formsubmitting)
- [loadingRecords](#event-loadingrecords)
- [recordAdded](#event-recordadded)
- [recordDeleted](#event-recorddeleted)
- [recordsLoaded](#event-recordsloaded)
- [recordUpdated](#event-recordupdated)
- [rowInserted](#event-rowinserted)
- [rowsRemoved](#event-rowsremoved)
- [rowUpdated](#event-rowupdated)
- [selectionChanged](#event-selectionchanged)

---

## `closeRequested(event, data)` {#event-closerequested}

This event is raised when the user clicks the close button/icon of the table. The close button is shown if [`showCloseButton`](#genopt-showclosebutton) is set to `true`.

---

## `formClosed(event, data)` {#event-formclosed}

This event is raised when an edit or create form dialog is closed.

### Parameters:
- **data.form**: The form as a jQuery selection.
- **data.formType**: Can be `'edit'` or `'create'`.
- **data.row**: The edited row (if the form is an edit form).

---

## `formCreated(event, data)` {#event-formcreated}

This event is raised when an edit or create form is created for a record.

### Parameters:
- **data.form**: The form as a jQuery selection.
- **data.formType**: Can be `'edit'` or `'create'`.
- **data.record**: The edited record (if the form is an edit form).
- **data.row**: The edited row (if the form is an edit form).

---

## `formSubmitting(event, data)` {#event-formsubmitting}

This event is raised when the save/submit button is clicked for a create or edit form.

### Parameters:
- **data.form**: The form as a jQuery selection.
- **data.formType**: Can be `'edit'` or `'create'`.
- **data.row**: The edited row (if the form is an edit form).

### Behavior:
- If the event callback returns `false`, the submit operation is canceled.

---

## `loadingRecords(event, data)` {#event-loadingrecords}

This event is raised just before an AJAX request to load records from the server.

---

## `recordAdded(event, data)` {#event-recordadded}

This event is raised when a user successfully creates and saves a new record.

### Parameters:
- **data.record**: The added record.
- **data.serverResponse**: The response JSON object returned from the server.

---

## `recordDeleted(event, data)` {#event-recorddeleted}

This event is raised when a user successfully deletes a record.

### Parameters:
- **data.record**: The deleted record.
- **data.row**: The deleted table row.
- **data.serverResponse**: The response JSON object returned from the server.

---

## `recordsLoaded(event, data)` {#event-recordsloaded}

This event is raised when jTable loads records from the server and refreshes the table.

### Parameters:
- **data.records**: All records loaded from the server.
- **data.serverResponse**: The response JSON object returned from the server.

---

## `recordUpdated(event, data)` {#event-recordupdated}

This event is raised when a user successfully updates a record.

### Parameters:
- **data.record**: The updated record.
- **data.row**: The updated table row.
- **data.serverResponse**: The response JSON object returned from the server.

---

## `rowInserted(event, data)` {#event-rowinserted}

This event is raised when a row is inserted into the table.

### Parameters:
- **data.row**: The inserted row.
- **data.record**: The related record.
- **data.isNewRow**: Set to `true` if the row is added by the user.

---

## `rowsRemoved(event, data)` {#event-rowsremoved}

This event is raised when rows are removed from the table.

### Parameters:
- **data.rows**: The removed rows as a jQuery selection.
- **data.reason**: The reason for removal (`'deleted'` or `'reloading'`).

---

## `rowUpdated(event, data)` {#event-rowupdated}

This event is raised when a row is updated.

### Parameters:
- **data.row**: The updated row.
- **data.record**: The related record.

---

## `selectionChanged(event, data)` {#event-selectionchanged}

This event is raised when the selected rows on the table change.

### Behavior:
- Use the `selectedRows` method to get the selected rows.
