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

> **NOTE**: When you create a jTable instance, a table is created, but no data is loaded into the table. Use the [`load` method](api_methods#met-load) to load data. See the [Getting Started](getting_started) document for detailed usage.

---

## Complete Reference

### 1. [General Options](api_general)
- [addRecordButton](api_general/#genopt-addrecordbutton)
- [ajaxSettings](api_general/#genopt-ajaxsettings)
- [animationsEnabled](api_general/#genopt-animationsenabled)
- [columnResizable](api_general/#genopt-columnresizable)
- [columnSelectable](api_general/#genopt-columnselectable)
- [defaultDateFormat](api_general/#genopt-defaultdateformat)
- [defaultSorting](api_general/#genopt-defaultsorting)
- [deleteConfirmation](api_general/#genopt-deleteconfirmation)
- [dialogShowEffect](api_general/#genopt-dialogshoweffect)
- [dialogHideEffect](api_general/#genopt-dialoghideeffect)
- [gotoPageArea](api_general/#genopt-gotopagearea)
- [jqueryuiTheme](api_general/#genopt-jqueryuitheme)
- [loadingAnimationDelay](api_general/#genopt-loadinganimationdelay)
- [messages](api_general/#genopt-messages)
- [multiselect](api_general/#genopt-multiselect)
- [multiSorting](api_general/#genopt-multisorting)
- [openChildAsAccordion](api_general/#genopt-openchildasaccordion)
- [paging](api_general/#genopt-paging)
- [pageList](api_general/#genopt-pagelist)
- [pageSize](api_general/#genopt-pagesize)
- [pageSizes](api_general/#genopt-pagesizes)
- [pageSizeChangeArea](api_general/#genopt-pagesizechangearea)
- [saveUserPreferences](api_general/#genopt-saveuserpreferences)
- [selecting](api_general/#genopt-selecting)
- [selectingCheckboxes](api_general/#genopt-selectingcheckboxes)
- [selectOnRowClick](api_general/#genopt-selectonrowclick)
- [showCloseButton](api_general/#genopt-showclosebutton)
- [sorting](api_general/#genopt-sorting)
- [tableId](api_general/#genopt-tableid)
- [title](api_general/#genopt-title)
- [toolbar](api_general/#genopt-toolbar)
- [unAuthorizedRequestRedirectUrl](api_general/#genopt-unauthorizedrequestredirecturl)

---

### 2. [Field Options](api_fieldoptions)
- [columnResizable](api_fieldoptions/#fopt-columnresizable)
- [create](api_fieldoptions/#fopt-create)
- [edit](api_fieldoptions/#fopt-edit)
- [defaultValue](api_fieldoptions/#fopt-defaultvalue)
- [dependsOn](api_fieldoptions/#fopt-dependson)
- [display](api_fieldoptions/#fopt-display)
- [input](api_fieldoptions/#fopt-input)
- [inputClass](api_fieldoptions/#fopt-inputclass)
- [inputTitle](api_fieldoptions/#fopt-inputtitle)
- [key](api_fieldoptions/#fopt-key)
- [list](api_fieldoptions/#fopt-list)
- [listClass](api_fieldoptions/#fopt-listclass)
- [options](api_fieldoptions/#fopt-options)
- [optionsSorting](api_fieldoptions/#fopt-optionssorting)
- [sorting](api_fieldoptions/#fopt-sorting)
- [title](api_fieldoptions/#fopt-title)
- [type](api_fieldoptions/#fopt-type)
- [visibility](api_fieldoptions/#fopt-visibility)
- [width](api_fieldoptions/#fopt-width)

---

### 3. [Actions](api_actions)
- [listAction](api_actions/#act-listaction)
- [createAction](api_actions/#act-createaction)
- [updateAction](api_actions/#act-updateaction)
- [deleteAction](api_actions/#act-deleteaction)

---

### 4. [Methods](api_methods)
- [addRecord](api_methods/#met-addrecord)
- [closeChildRow](api_methods/#met-closechildrow)
- [closeChildTable](api_methods/#met-closechildtable)
- [changeColumnVisibility](api_methods/#met-changecolumnvisibility)
- [deleteRecord](api_methods/#met-deleterecord)
- [deleteRows](api_methods/#met-deleterows)
- [destroy](api_methods/#met-destroy)
- [getChildRow](api_methods/#met-getchildrow)
- [getRowByKey](api_methods/#met-getrowbykey)
- [isChildRowOpen](api_methods/#met-ischildrowopen)
- [load](api_methods/#met-load)
- [openChildRow](api_methods/#met-openchildrow)
- [openChildTable](api_methods/#met-openchildtable)
- [reload](api_methods/#met-reload)
- [selectedRows](api_methods/#met-selectedrows)
- [selectRows](api_methods/#met-selectrows)
- [showCreateForm](api_methods/#met-showcreateform)
- [updateRecord](api_methods/#met-updaterecord)

---

### 5. [Events](api_events)
- [closeRequested](api_events/#event-closerequested)
- [formClosed](api_events/#event-formclosed)
- [formCreated](api_events/#event-formcreated)
- [formSubmitting](api_events/#event-formsubmitting)
- [loadingRecords](api_events/#event-loadingrecords)
- [recordAdded](api_events/#event-recordadded)
- [recordDeleted](api_events/#event-recorddeleted)
- [recordsLoaded](api_events/#event-recordsloaded)
- [recordUpdated](api_events/#event-recordupdated)
- [rowInserted](api_events/#event-rowinserted)
- [rowsRemoved](api_events/#event-rowsremoved)
- [rowUpdated](api_events/#event-rowupdated)
- [selectionChanged](api_events/#event-selectionchanged)

---

### 6. [Localization](api_localization)
