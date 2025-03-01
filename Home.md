# jTable API Reference

**jTable** is used to develop **AJAX**-based **CRUD** (Create/Retrieve/Update/Delete) tables without coding **HTML** and **JavaScript**. The only required HTML tag is a simple `div` element in your page:

```html
<div id="MyTableContainer"></div>
```

To initialize a **jTable** instance, you can call the `jtable` method in the `ready` event of the `document`:

```javascript
<script type="text/javascript">
    $(document).ready(function () {        	
       $('#MyTableContainer').jtable({
            
            // General options come here

            actions: {
                // Action definitions come here
            },
            fields: {
                // Field definitions come here
            }

            // Event handlers...
        });		
    });
</script>
```

**jTable** has three types of **options**:

1. **General options**: Define the general behavior of the jTable instance.
2. **Actions**: Define how to communicate from the client to the server.
3. **Fields**: Define the structure of the record, create/edit forms, and table. A row in the table is called a "record," which must have fields like a relational database table.

> **NOTE**: When you create a jTable instance, a table is created, but no data is loaded into the table. Use the [`load` method](#met-load) to load data. See the [Getting Started](#) document for detailed usage.

---

## Complete Reference

### 1. [General Options](api_general.md)
- [addRecordButton](#genopt-addrecordbutton)
- [ajaxSettings](#genopt-ajaxsettings)
- [animationsEnabled](#genopt-animationsenabled)
- [columnResizable](#genopt-columnresizable)
- [columnSelectable](#genopt-columnselectable)
- [defaultDateFormat](#genopt-defaultdateformat)
- [defaultSorting](#genopt-defaultsorting)
- [deleteConfirmation](#genopt-deleteconfirmation)
- [dialogShowEffect](#genopt-dialogshoweffect)
- [dialogHideEffect](#genopt-dialoghideeffect)
- [gotoPageArea](#genopt-gotopagearea)
- [jqueryuiTheme](#genopt-jqueryuitheme)
- [loadingAnimationDelay](#genopt-loadinganimationdelay)
- [messages](#genopt-messages)
- [multiselect](#genopt-multiselect)
- [multiSorting](#genopt-multisorting)
- [openChildAsAccordion](#genopt-openchildasaccordion)
- [paging](#genopt-paging)
- [pageList](#genopt-pagelist)
- [pageSize](#genopt-pagesize)
- [pageSizes](#genopt-pagesizes)
- [pageSizeChangeArea](#genopt-pagesizechangearea)
- [saveUserPreferences](#genopt-saveuserpreferences)
- [selecting](#genopt-selecting)
- [selectingCheckboxes](#genopt-selectingcheckboxes)
- [selectOnRowClick](#genopt-selectonrowclick)
- [showCloseButton](#genopt-showclosebutton)
- [sorting](#genopt-sorting)
- [tableId](#genopt-tableid)
- [title](#genopt-title)
- [toolbar](#genopt-toolbar)
- [unAuthorizedRequestRedirectUrl](#genopt-unauthorizedrequestredirecturl)

---

### 2. [Field Options](api_fieldoptions.md)
- [columnResizable](#fopt-columnresizable)
- [create](#fopt-create)
- [edit](#fopt-edit)
- [defaultValue](#fopt-defaultvalue)
- [dependsOn](#fopt-dependson)
- [display](#fopt-display)
- [input](#fopt-input)
- [inputClass](#fopt-inputclass)
- [inputTitle](#fopt-inputtitle)
- [key](#fopt-key)
- [list](#fopt-list)
- [listClass](#fopt-listclass)
- [options](#fopt-options)
- [optionsSorting](#fopt-optionssorting)
- [sorting](#fopt-sorting)
- [title](#fopt-title)
- [type](#fopt-type)
- [visibility](#fopt-visibility)
- [width](#fopt-width)

---

### 3. [Actions](api_actions.md)
- [listAction](#act-listaction)
- [createAction](#act-createaction)
- [updateAction](#act-updateaction)
- [deleteAction](#act-deleteaction)

---

### 4. [Methods](api_methods.md)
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

### 5. [Events](api_events.md)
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

### 6. [Localization](api_localization.md)
