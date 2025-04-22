<?php

try
{
	// Open database connection
	$con = mysqli_connect("localhost","root","");
	mysqli_select_db("jtabletestdb", $con);

	// Getting records (listAction)
	if ($_GET["action"] == "list") // the GET param comes from the listAction value in the jTable definition
	{
		// Get records from database
		$result = mysqli_query("SELECT * FROM people;");
		
		// Add all records to an array
		$rows = [];
		while($row = mysqli_fetch_array($result)) {
		    $rows[] = $row;
		}

		// Return result to jTable
        $jTableResult = [
            'Result' => "OK",
            'Records' => $rows
        ];
		print json_encode($jTableResult);
	}
	// Creating a new record (createAction)
	else if($_GET["action"] == "create") // the GET param comes from the createAction value in the jTable definition
	{
		// Insert record into database
        // by default jTable submits all relevant info via POST (see ajaxSettings)
		$result = mysqli_query("INSERT INTO people(Name, Age, RecordDate) VALUES('" . $_POST["Name"] . "', " . $_POST["Age"] . ",now());");
		
		// Get last inserted record (to return to jTable)
		$result = mysqli_query("SELECT * FROM people WHERE PersonId = LAST_INSERT_ID();");
		$row = mysqli_fetch_array($result);

		// Return result to jTable
        $jTableResult = [
            'Result' => "OK",
            'Record' => $row
        ];
		print json_encode($jTableResult);
	}
	// Updating a record (updateAction)
	else if ($_GET["action"] == "update") // the GET param comes from the updateAction value in the jTable definition
	{
		// Update record in database
        // by default jTable submits all relevant info via POST (see ajaxSettings)
		$result = mysqli_query("UPDATE people SET Name = '" . $_POST["Name"] . "', Age = " . $_POST["Age"] . " WHERE PersonId = " . $_POST["PersonId"] . ";");

		// Return result to jTable
        $jTableResult = [
            'Result' => "OK"
        ];
		print json_encode($jTableResult);
	}
	// Deleting a record (deleteAction)
	else if ($_GET["action"] == "delete") // the GET param comes from the deleteAction value in the jTable definition
	{
		// Delete from database
        // by default jTable submits all relevant info via POST (see ajaxSettings)
		$result = mysqli_query("DELETE FROM people WHERE PersonId = " . $_POST["PersonId"] . ";");

		// Return result to jTable
        $jTableResult = [
            'Result' => "OK"
        ];
		print json_encode($jTableResult);
	}

	// Close database connection
	mysqli_close($con);

} catch(Exception $ex) {
    // Return error message
    $jTableResult = [
        'Result' => "ERROR",
        'Messag' => $ex->getMessage(),
        ];
	print json_encode($jTableResult);
}
	
?>
