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

> **NOTE**: When you create a jTable instance, a table is created, but no data is loaded into the table. Use the [`load` method](api_methods.md/#met-load) to load data. See the [Getting Started](getting_started.md) document for detailed usage.

---

## Complete Reference

### 1. [General Options](api_general.md)
- [addRecordButton](api_general.md/#genopt-addrecordbutton)
- [ajaxSettings](api_general.md/#genopt-ajaxsettings)
- [animationsEnabled](api_general.md/#genopt-animationsenabled)
- [columnResizable](api_general.md/#genopt-columnresizable)
- [columnSelectable](api_general.md/#genopt-columnselectable)
- [defaultDateFormat](api_general.md/#genopt-defaultdateformat)
- [defaultSorting](api_general.md/#genopt-defaultsorting)
- [deleteConfirmation](api_general.md/#genopt-deleteconfirmation)
- [dialogShowEffect](api_general.md/#genopt-dialogshoweffect)
- [dialogHideEffect](api_general.md/#genopt-dialoghideeffect)
- [gotoPageArea](api_general.md/#genopt-gotopagearea)
- [jqueryuiTheme](api_general.md/#genopt-jqueryuitheme)
- [loadingAnimationDelay](api_general.md/#genopt-loadinganimationdelay)
- [messages](api_general.md/#genopt-messages)
- [multiselect](api_general.md/#genopt-multiselect)
- [multiSorting](api_general.md/#genopt-multisorting)
- [openChildAsAccordion](api_general.md/#genopt-openchildasaccordion)
- [paging](api_general.md/#genopt-paging)
- [pageList](api_general.md/#genopt-pagelist)
- [pageSize](api_general.md/#genopt-pagesize)
- [pageSizes](api_general.md/#genopt-pagesizes)
- [pageSizeChangeArea](api_general.md/#genopt-pagesizechangearea)
- [saveUserPreferences](api_general.md/#genopt-saveuserpreferences)
- [selecting](api_general.md/#genopt-selecting)
- [selectingCheckboxes](api_general.md/#genopt-selectingcheckboxes)
- [selectOnRowClick](api_general.md/#genopt-selectonrowclick)
- [showCloseButton](api_general.md/#genopt-showclosebutton)
- [sorting](api_general.md/#genopt-sorting)
- [tableId](api_general.md/#genopt-tableid)
- [title](api_general.md/#genopt-title)
- [toolbar](api_general.md/#genopt-toolbar)
- [unAuthorizedRequestRedirectUrl](api_general.md/#genopt-unauthorizedrequestredirecturl)

---

### 2. [Field Options](api_fieldoptions.md)
- [columnResizable](api_fieldoptions.md/#fopt-columnresizable)
- [create](api_fieldoptions.md/#fopt-create)
- [edit](api_fieldoptions.md/#fopt-edit)
- [defaultValue](api_fieldoptions.md/#fopt-defaultvalue)
- [dependsOn](api_fieldoptions.md/#fopt-dependson)
- [display](api_fieldoptions.md/#fopt-display)
- [input](api_fieldoptions.md/#fopt-input)
- [inputClass](api_fieldoptions.md/#fopt-inputclass)
- [inputTitle](api_fieldoptions.md/#fopt-inputtitle)
- [key](api_fieldoptions.md/#fopt-key)
- [list](api_fieldoptions.md/#fopt-list)
- [listClass](api_fieldoptions.md/#fopt-listclass)
- [options](api_fieldoptions.md/#fopt-options)
- [optionsSorting](api_fieldoptions.md/#fopt-optionssorting)
- [sorting](api_fieldoptions.md/#fopt-sorting)
- [title](api_fieldoptions.md/#fopt-title)
- [type](api_fieldoptions.md/#fopt-type)
- [visibility](api_fieldoptions.md/#fopt-visibility)
- [width](api_fieldoptions.md/#fopt-width)

---

### 3. [Actions](api_actions.md)
- [listAction](api_actions.md/#act-listaction)
- [createAction](api_actions.md/#act-createaction)
- [updateAction](api_actions.md/#act-updateaction)
- [deleteAction](api_actions.md/#act-deleteaction)

---

### 4. [Methods](api_methods.md)
- [addRecord](api_methods.md/#met-addrecord)
- [closeChildRow](api_methods.md/#met-closechildrow)
- [closeChildTable](api_methods.md/#met-closechildtable)
- [changeColumnVisibility](api_methods.md/#met-changecolumnvisibility)
- [deleteRecord](api_methods.md/#met-deleterecord)
- [deleteRows](api_methods.md/#met-deleterows)
- [destroy](api_methods.md/#met-destroy)
- [getChildRow](api_methods.md/#met-getchildrow)
- [getRowByKey](api_methods.md/#met-getrowbykey)
- [isChildRowOpen](api_methods.md/#met-ischildrowopen)
- [load](api_methods.md/#met-load)
- [openChildRow](api_methods.md/#met-openchildrow)
- [openChildTable](api_methods.md/#met-openchildtable)
- [reload](api_methods.md/#met-reload)
- [selectedRows](api_methods.md/#met-selectedrows)
- [selectRows](api_methods.md/#met-selectrows)
- [showCreateForm](api_methods.md/#met-showcreateform)
- [updateRecord](api_methods.md/#met-updaterecord)

---

### 5. [Events](api_events.md)
- [closeRequested](api_events.md/#event-closerequested)
- [formClosed](api_events.md/#event-formclosed)
- [formCreated](api_events.md/#event-formcreated)
- [formSubmitting](api_events.md/#event-formsubmitting)
- [loadingRecords](api_events.md/#event-loadingrecords)
- [recordAdded](api_events.md/#event-recordadded)
- [recordDeleted](api_events.md/#event-recorddeleted)
- [recordsLoaded](api_events.md/#event-recordsloaded)
- [recordUpdated](api_events.md/#event-recordupdated)
- [rowInserted](api_events.md/#event-rowinserted)
- [rowsRemoved](api_events.md/#event-rowsremoved)
- [rowUpdated](api_events.md/#event-rowupdated)
- [selectionChanged](api_events.md/#event-selectionchanged)

---

### 6. [Localization](api_localization.md)
