# jTable API Reference - Field Options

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

A field definition defines the structure and behavior of a field of the record. It's generally formatted as:

```javascript
FieldName: {
    // Field options
}
```

---

## `columnResizable` {#fopt-columnresizable}
- **Type**: Boolean
- **Default**: `true`
- **Description**: Indicates whether this column can be resized by the user. The table's [`columnResizable`](#genopt-columnresizable) option must be set to `true` (default) to use this option.

---

## `create` {#fopt-create}
- **Type**: Boolean
- **Default**: `true`
- **Description**: Indicates whether this field is shown in the "create record" form. Default is `false` for the [`key`](#fopt-key) field and `true` for other fields.

---

## `edit` {#fopt-edit}
- **Type**: Boolean
- **Default**: `true`
- **Description**: Indicates whether this field is shown in the "edit record" form. Default is `false` for the [`key`](#fopt-key) field and `true` for other fields.

---

## `defaultValue` {#fopt-defaultvalue}
- **Type**: String
- **Default**: None
- **Description**: Sets a default value for the field. It must be a valid value (e.g., for an option list, it must be one of the options).

---

## `dependsOn` {#fopt-dependson}
- **Type**: String or Array
- **Default**: None
- **Description**: Used to create **cascaded dropdowns**. If a combobox field depends on another combobox, jTable can automatically create cascaded dropdowns.

Example:
```javascript
CountryId: {
    title: 'Country',
    options: 'Demo/GetCountryOptions',
    list: false
},
CityId: {
    title: 'City',
    dependsOn: 'CountryId', // Cities depend on countries.
    options: function (data) {
        if (data.source == 'list') {
            return 'Demo/GetCityOptions?countryId=0'; // Return URL for all cities.
        }
        return 'Demo/GetCityOptions?countryId=' + data.dependedValues.CountryId;
    }
}
```

A field can depend on multiple fields. Use a comma-separated string or an array:
- `dependsOn: 'ContinentalId,CountryId'`
- `dependsOn: ['ContinentalId', 'CountryId']`

---

## `display` {#fopt-display}
- **Type**: Function
- **Default**: None
- **Description**: Allows you to define a fully custom column for the table. The return value of this function is shown in the table.

Example:
```javascript
TestColumn: {
    title: 'Test',
    display: function (data) {
        return '<b>test</b>';
    }
}
```

- `data.record`: Contains the record of the row.
- Use this for calculated columns, child tables, etc.

---

## `input` {#fopt-input}
- **Type**: Function
- **Default**: None
- **Description**: Allows you to define a fully custom input element for create/edit forms.

Example:
```javascript
Name: {
    title: 'Name',
    input: function (data) {
        if (data.record) {
            return '<input type="text" name="Name" value="' + data.record.Name + '" />';
        } else {
            return '<input type="text" name="Name" value="Enter your name" />';
        }
    }
}
```

- `data.formType`: Can be `'create'` or `'edit'`.
- `data.record`: The editing record (for `'edit'` forms).
- `data.value`: The current value of the field.

---

## `inputClass` {#fopt-inputclass}
- **Type**: String
- **Default**: None
- **Description**: Adds a CSS class to the input element for this field in create/edit forms.

---

## `inputTitle` {#fopt-inputtitle}
- **Type**: String
- **Default**: None
- **Description**: Sets a different title for the field in create/edit forms. If not set, the [`title`](#fopt-title) option is used.

---

## `key` {#fopt-key}
- **Type**: Boolean
- **Default**: `false`
- **Description**: Indicates whether this field is the **primary key** of the record. Every record must have one key field.

- If `key` is `true`, [`create`](#fopt-create) and [`edit`](#fopt-edit) default to `false`.
- If the key field is not editable, a hidden input is generated for it.

---

## `list` {#fopt-list}
- **Type**: Boolean
- **Default**: `true`
- **Description**: Indicates whether this field is shown in the table.

---

## `listClass` {#fopt-listclass}
- **Type**: String
- **Default**: None
- **Description**: Adds a CSS class to the table cell (`<td>`) for this field.

---

## `options` {#fopt-options}
- **Type**: Object, Array, URL, or Function
- **Default**: None
- **Description**: Defines the source for an option list (e.g., combobox, radio buttons).

### Defining an Object
```javascript
PhoneType: {
    title: 'Phone type',
    options: { '1': 'Home phone', '2': 'Office phone', '3': 'Cell phone' }
}
```

### Defining an Array
```javascript
PhoneType: {
    title: 'Phone type',
    options: [
        { Value: '1', DisplayText: 'Home phone' },
        { Value: '2', DisplayText: 'Office phone' },
        { Value: '3', DisplayText: 'Cell phone' }
    ]
}
```

### Defining a URL
```javascript
PhoneType: {
    title: 'Phone type',
    options: '/Demo/GetPhoneTypes.php'
}
```

Server response:
```json
{
    "Result": "OK",
    "Options": [
        { "DisplayText": "Home phone", "Value": "1" },
        { "DisplayText": "Office phone", "Value": "2" },
        { "DisplayText": "Cell phone", "Value": "3" }
    ]
}
```

### Defining a Function
```javascript
PhoneType: {
    title: 'Phone type',
    options: function (data) {
        if (data.source == 'list') {
            return '/Demo/GetPhoneTypes.php?UserType=0';
        }
        return '/Demo/GetPhoneTypes.php?UserType=' + data.record.UserType;
    }
}
```

- `data.source`: Can be `'list'`, `'create'`, or `'edit'`.
- `data.record`: The related record.
- `data.dependedValues`: Values of depended fields (if [`dependsOn`](#fopt-dependson) is used).

---

## `optionsSorting` {#fopt-optionssorting}
- **Type**: String
- **Default**: None
- **Description**: Sorts options. Possible values:
  - `'value'`: Sorts by value (ascending).
  - `'value-desc'`: Sorts by value (descending).
  - `'text'`: Sorts by display text (ascending).
  - `'text-desc'`: Sorts by display text (descending).

---

## `sorting` {#fopt-sorting}
- **Type**: Boolean
- **Default**: `true`
- **Description**: Indicates whether this column can be used to sort the table.

---

## `title` {#fopt-title}
- **Type**: String
- **Default**: None
- **Description**: The column header in the table and label in the forms for this field.

---

## `type` {#fopt-type}
- **Type**: String
- **Default**: `'text'`
- **Description**: The data type for this field. Possible values:
  - `'password'`: Shows a password input.
  - `'textarea'`: Shows a textarea.
  - `'date'`: Shows a date picker.
  - `'radiobutton'`: Shows a radio button list.
  - `'checkbox'`: Shows a checkbox.
  - `'hidden'`: Hides the field in the table.

---

## `visibility` {#fopt-visibility}
- **Type**: String
- **Default**: `'visible'`
- **Description**: Controls the visibility of the column. Possible values:
  - `'fixed'`: Always visible (cannot be hidden by the user).
  - `'visible'`: Visible by default (can be hidden by the user).
  - `'hidden'`: Hidden by default (can be shown by the user).

---

## `width` {#fopt-width}
- **Type**: Percentage
- **Default**: `'10%'`
- **Description**: The width of the column in the table (e.g., `'30%'`). Ensure all column widths add up to 100%.
