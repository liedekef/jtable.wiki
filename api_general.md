# jTable API Reference - General Options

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

## How to Set General Options

General options can be set either for an instance of jTable or for all jTable instances.

### Per Instance Options
Set options in jTable initialization code. For example, to disable column resizing:

```javascript
<script type="text/javascript">
    $(document).ready(function () {        	
       $('#MyTableContainer').jtable({
            columnResizable: false, // Disable column resizing
            // Other options...
        });		
    });
</script>
```

### Global Options
To disable column resizing for all jTable instances:

```javascript
<script type="text/javascript" src="/Scripts/jtable/jquery.jtable.js">
<script type="text/javascript">
    $.hik.jtable.prototype.options.columnResizable = false;
</script>
```

### Extending Options
To set multiple options:

```javascript
<script type="text/javascript" src="/Scripts/jtable/jquery.jtable.js">
<script type="text/javascript">
    $.extend(true, $.hik.jtable.prototype.options, {
        columnResizable: false,
        animationsEnabled: false,
        ajaxSettings: {
            type: 'GET'
        }
    });
</script>
```

---

## List of General Options

### `addRecordButton`
- **Type**: jQuery object
- **Default**: Auto-generated link
- **Description**: A jQuery object that can be used instead of the '+ add new record' link.

---

### `ajaxSettings`
- **Type**: Object
- **Default**:
  ```javascript
  ajaxSettings: {
      type: 'POST',
      dataType: 'json'
  }
  ```
- **Description**: Defines default options for all AJAX requests performed by jTable. See [jQuery's $.ajax](http://api.jquery.com/jQuery.ajax/) for all available options.

---

### `animationsEnabled`
- **Type**: Boolean
- **Default**: `true`
- **Description**: Indicates whether jTable shows animations when creating, updating, or deleting a row.

---

### `columnResizable`
- **Type**: Boolean
- **Default**: `true`
- **Description**: Indicates whether jTable allows users to resize data columns by dragging.

---

### `columnSelectable`
- **Type**: Boolean
- **Default**: `true`
- **Description**: Indicates whether jTable allows users to show/hide data columns by right-clicking the table header.

---

### `defaultDateFormat`
- **Type**: String
- **Default**: `'yy-mm-dd'`
- **Description**: Default format of a date field. See [jQueryUI datepicker formats](http://docs.jquery.com/UI/Datepicker/formatDate).

---

### `defaultSorting`
- **Type**: String
- **Default**: None
- **Description**: Default sorting of the table. Example: `'Name ASC'` or `'Name DESC'`.

---

### `deleteConfirmation`
- **Type**: Boolean or Function
- **Default**: `true`
- **Description**: Controls the delete confirmation process. If a function, it can customize the confirmation message and behavior.

Example:
```javascript
deleteConfirmation: function(data) {
    data.deleteConfirmMessage = 'Are you sure to delete person ' + data.record.Name + '?';
}
```

---

### `dialogShowEffect`
- **Type**: String
- **Default**: `'fade'`
- **Description**: jQueryUI effect used when opening a dialog. Options include `'blind'`, `'bounce'`, `'clip'`, etc.

---

### `dialogHideEffect`
- **Type**: String
- **Default**: `'fade'`
- **Description**: jQueryUI effect used when closing a dialog.

---

### `gotoPageArea`
- **Type**: String
- **Default**: `'combobox'`
- **Description**: Determines how to show the 'go to page' input. Options:
  - `'combobox'`: Show a combobox with all pages.
  - `'textbox'`: Show a text box.
  - `'none'`: Do not show the input.

---

### `jqueryuiTheme`
- **Type**: Boolean
- **Default**: `false`
- **Description**: If `true`, jTable uses jQueryUI's color schema and styles.

---

### `loadingAnimationDelay`
- **Type**: Integer
- **Default**: `500`
- **Description**: Delay (in milliseconds) before showing the 'loading...' animation.

---

### `messages`
- **Type**: Object
- **Description**: Used to localize jTable. See [localization](#).

---

### `multiselect`
- **Type**: Boolean
- **Default**: `false`
- **Description**: Indicates whether jTable allows users to select multiple rows at once.

---

### `multiSorting`
- **Type**: Boolean
- **Default**: `false`
- **Description**: Indicates whether jTable allows users to sort by multiple columns.

---

### `openChildAsAccordion`
- **Type**: Boolean
- **Default**: `false`
- **Description**: If `true`, jTable automatically closes other open child tables when a new one is opened.

---

### `paging`
- **Type**: Boolean
- **Default**: `false`
- **Description**: Indicates whether jTable uses paging.

---

### `pageList`
- **Type**: String
- **Default**: `'normal'`
- **Description**: Determines the type of page list. Options:
  - `'minimal'`: Show only first, previous, next, and last links.
  - `'normal'`: Show page numbers in addition to 'minimal'.

---

### `pageSize`
- **Type**: Number
- **Default**: `10`
- **Description**: Number of rows per page.

---

### `pageSizes`
- **Type**: Array of Numbers
- **Default**: `[10, 25, 50, 100, 250, 500]`
- **Description**: Determines the options in the 'page size change combobox'.

---

### `pageSizeChangeArea`
- **Type**: Boolean
- **Default**: `true`
- **Description**: Determines whether the 'page size change combobox' is visible.

---

### `saveUserPreferences`
- **Type**: Boolean
- **Default**: `true`
- **Description**: Indicates whether jTable saves/loads user preferences (e.g., resized columns).

---

### `selecting`
- **Type**: Boolean
- **Default**: `false`
- **Description**: Indicates whether jTable allows users to select rows.

---

### `selectingCheckboxes`
- **Type**: Boolean
- **Default**: `false`
- **Description**: Indicates whether jTable shows a checkbox column for selecting rows.

---

### `selectOnRowClick`
- **Type**: Boolean
- **Default**: `true`
- **Description**: Indicates whether users can select a row by clicking anywhere on it.

---

### `showCloseButton`
- **Type**: Boolean
- **Default**: `false`
- **Description**: Indicates whether jTable shows a close button for the table.

---

### `sorting`
- **Type**: Boolean
- **Default**: `false`
- **Description**: Indicates whether jTable allows sorting.

---

### `tableId`
- **Type**: String
- **Default**: None
- **Description**: A unique identifier for the table, used for saving/restoring user preferences.

---

### `title`
- **Type**: String
- **Default**: None
- **Description**: A string shown at the top of the table.

---

### `toolbar`
- **Type**: Object
- **Default**:
  ```javascript
  toolbar: {
      hoverAnimation: true,
      hoverAnimationDuration: 60,
      hoverAnimationEasing: undefined,
      items: []
  }
  ```
- **Description**: Controls the jTable toolbar and its items.

Example:
```javascript
toolbar: {
    items: [{
        icon: '/images/excel.png',
        text: 'Export to Excel',
        click: function () {
            // Custom code...
        }
    }]
}
```

---

### `unAuthorizedRequestRedirectUrl`
- **Type**: String
- **Default**: None
- **Description**: URL to redirect when an AJAX request returns `UnAuthorizedRequest = true` or HTTP status 401.
