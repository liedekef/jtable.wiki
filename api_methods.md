# jTable API Reference - Methods

- [addRecord](#met-addrecord)
- [closeChildRow](#met-closechildrow)
- [closeChildTable](#met-closechildtable)
- [changeColumnVisibility](#met-changecolumnvisibility)
- [deleteRecord](#met-deleterecord)
- [deleteRows](#met-deleterows)
- [destroy](#met-destroy)
- [getChildRow](#met-getchildrow)
- [getRowByKey](#met-getrowbykey)
- [isChildRowOpen](#met-ischildrowopen)
- [load](#met-load)
- [openChildRow](#met-openchildrow)
- [openChildTable](#met-openchildtable)
- [reload](#met-reload)
- [selectedRows](#met-selectedrows)
- [selectRows](#met-selectrows)
- [showCreateForm](#met-showcreateform)
- [updateRecord](#met-updaterecord)

---

## `addRecord(options)` {#met-addrecord}

This method is used to add a new record to the table programmatically.

### Parameters:
- **record**: The record object to add (required).
- **clientOnly** (boolean, default: `false`): If `true`, the record is only added to the table, not to the server.
- **animationsEnabled** (boolean, default: table's behavior): If `false`, no animation is shown.
- **url** (string, default: `createAction` of the table): A custom URL for creating the record.
- **success** (function): Callback when the record is successfully added.
- **error** (function): Callback if an error occurs.

### Example:
```javascript
$('#StudentTableContainer').jtable('addRecord', {
    record: {
        Name: 'Halil Ibrahim Kalkan',
        EmailAddress: 'hikalkan@example.com',
        Password: '123',
        Gender: 'M',
        CityId: 4,
        BirthDate: '2002-11-18',
        Education: '2',
        About: 'Adding test record',
        IsActive: true,
        RecordDate: '2011-11-12'
    }
});
```

---

## `closeChildRow(row)` {#met-closechildrow}

Closes an open child row for a table row. Used internally by jTable to close child tables.

---

## `closeChildTable(row, closed)` {#met-closechildtable}

Closes an open child table for a table row.

### Parameters:
- **row**: The jQuery row object.
- **closed**: Callback function called when the child table is closed.

---

## `changeColumnVisibility(columnName, visibility)` {#met-changecolumnvisibility}

Changes the visibility of a column.

### Parameters:
- **columnName**: The name of the column.
- **visibility**: Can be `'fixed'`, `'visible'`, or `'hidden'`.

---

## `deleteRecord(options)` {#met-deleterecord}

Deletes an existing record from the table programmatically.

### Parameters:
- **key**: The key (ID) of the record to delete (required).
- **clientOnly** (boolean, default: `false`): If `true`, the record is only deleted from the table, not from the server.
- **animationsEnabled** (boolean, default: table's behavior): If `false`, no animation is shown.
- **url** (string, default: `deleteAction` of the table): A custom URL for deleting the record.
- **success** (function): Callback when the record is successfully deleted.
- **error** (function): Callback if an error occurs.

### Example:
```javascript
$('#StudentTableContainer').jtable('deleteRecord', {
    key: 42
});
```

---

## `deleteRows(rows)` {#met-deleterows}

Deletes the specified rows from the server and table.

### Parameters:
- **rows**: A jQuery selection of rows to delete.

---

## `destroy()` {#met-destroy}

Completely removes the table from its container.

---

## `getChildRow(row)` {#met-getchildrow}

Returns the child row for a table row. Used to add custom content to the child row.

---

## `getRowByKey(key)` {#met-getrowbykey}

Returns the jQuery row object for a record by its key.

---

## `isChildRowOpen(row)` {#met-ischildrowopen}

Returns `true` if the child row is open for the specified row.

---

## `load(postData, completeCallback)` {#met-load}

Loads records from the server.

### Parameters:
- **postData**: Optional data to send to the server.
- **completeCallback**: Callback function called when loading is complete.

### Example:
```javascript
$('#PersonTable').jtable('load', { CityId: 2, Name: 'Halil' });
```

---

## `openChildRow(row)` {#met-openchildrow}

Opens a child row for a table row. Used to show custom content.

---

## `openChildTable(row, tableOptions, opened)` {#met-openchildtable}

Opens a child table for a table row.

### Parameters:
- **row**: The jQuery row object.
- **tableOptions**: Standard jTable options for the child table.
- **opened**: Callback function called when the child table is opened.

### Example:
```javascript
Phones: {
    title: '',
    width: '5%',
    sorting: false,
    edit: false,
    create: false,
    listClass: 'child-opener-image-column',
    display: function (personData) {
        // Create an image that will be used to open the child table
        var $img = $('<img class="child-opener-image" src="/Content/images/Misc/phone.png" title="Edit phone numbers" />');
        // Open child table when user clicks the image
        $img.click(function () {
            $('#PersonTable').jtable('openChildTable',
                $img.closest('tr'),
                {
                    title: personData.record.Name + ' - Phone numbers',
                    actions: {
                        listAction: '/PagingPerson/PhoneList?PersonId=' + personData.record.PersonId,
                        deleteAction: '/PagingPerson/DeletePhone',
                        updateAction: '/PagingPerson/UpdatePhone',
                        createAction: '/PagingPerson/CreatePhone?PersonId=' + personData.record.PersonId
                    },
                    fields: {
                        PhoneId: {
                            key: true,
                            create: false,
                            edit: false,
                            list: false
                        },
                        PhoneType: {
                            title: 'Phone type',
                            width: '30%',
                            options: { '1': 'Home phone', '2': 'Office phone', '3': 'Cell phone' }
                        },
                        Number: {
                            title: 'Phone Number',
                            width: '30%'
                        },
                        RecordDate: {
                            title: 'Record date',
                            width: '20%',
                            type: 'date',
                            displayFormat: 'dd.mm.yy',
                            create: false,
                            edit: false
                        }
                    }
                }, function (data) { // opened handler
                    data.childTable.jtable('load');
                });
        });
        // Return image to show on the person row
        return $img;
    }
}
```

---

## `reload(completeCallback)` {#met-reload}

Reloads records from the server using the last `postData`.

### Parameters:
- **completeCallback**: Callback function called when reloading is complete.

---

## `selectedRows()` {#met-selectedrows}

Returns all selected rows as a jQuery selection.

### Example:
```javascript
var $selectedRows = $('#PersonTable').jtable('selectedRows');
$selectedRows.each(function () {
    var record = $(this).data('record');
    var personId = record.PersonId;
    var name = record.Name;
});
```

---

## `selectRows(rows)` {#met-selectrows}

Selects the specified rows.

### Parameters:
- **rows**: A jQuery selection of rows to select.

---

## `showCreateForm()` {#met-showcreateform}

Programmatically opens a "create new record" form dialog.

---

## `updateRecord(options)` {#met-updaterecord}

Updates an existing record on the table programmatically.

### Parameters:
- **record**: The record object to update (required).
- **clientOnly** (boolean, default: `false`): If `true`, the record is only updated on the table, not on the server.
- **animationsEnabled** (boolean, default: table's behavior): If `false`, no animation is shown.
- **url** (string, default: `updateAction` of the table): A custom URL for updating the record.
- **success** (function): Callback when the record is successfully updated.
- **error** (function): Callback if an error occurs.

### Example:
```javascript
$('#StudentTableContainer').jtable('updateRecord', {
    record: {
        StudentId: 42,
        Name: 'Halil Kalkan',
        EmailAddress: 'hikalkan@example.com',
        Password: '123456',
        Gender: 'M',
        CityId: 4,
        BirthDate: '2001-11-18',
        Education: '3',
        About: 'Updated this record',
        IsActive: true,
        RecordDate: '2012-01-05'
    }
});
```
