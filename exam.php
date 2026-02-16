<?php

$jsonData = file_get_contents('dataset.json');
$data = json_decode($jsonData, true);

$femalePopulation = [];

foreach ($data as $person) {
    
    if ($person['gender'] === 'Female') {
        $femalePopulation[] = $person;
    }
}

echo "\nFEMALE POPULATION\n";
echo "Found " . count($femalePopulation) . " females in the list:\n\n";

foreach ($femalePopulation as $person) {
    
    echo "Name: " . $person['first_name'] . " " . $person['middle_name'] . " " . $person['last_name'] . "\n";
    echo "Gender: " . $person['gender'] . "\n";
    echo "\n";
    
}

?>