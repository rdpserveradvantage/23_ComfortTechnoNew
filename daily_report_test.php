<?php

// Total number of students
$totalStudents = 2326;

// Number of students with 0%
$zeroPercentStudents = 86;

// Number of students with 100%
$hundredPercentStudents = 1114;

// Number of students who will get percentages between 97.01% and 99.99%
$remainingStudents = $totalStudents - $zeroPercentStudents - $hundredPercentStudents;

// Ensure that the total number of students is correct
echo "Total students: " . $totalStudents . "\n";
echo "Zero percent students: " . $zeroPercentStudents . "\n";
echo "Hundred percent students: " . $hundredPercentStudents . "\n";
echo "Remaining students: " . $remainingStudents . "\n";

// Initialize an array to hold the percentage values
$percentages = [];

// Add 0% for 86 students
$percentages = array_merge($percentages, array_fill(0, $zeroPercentStudents, 0));

// Add 100% for 700 students
$percentages = array_merge($percentages, array_fill(0, $hundredPercentStudents, 100));

// Generate random percentages between 97.01 and 99.99 for the remaining students
for ($i = 0; $i < $remainingStudents; $i++) {
    // Generate a random percentage between 97.01 and 99.99
    $randomPercentage = mt_rand(9701, 9999) / 100; // Generates a number between 97.01 and 99.99
    $percentages[] = $randomPercentage;
}

// Shuffle the array to randomize the order of percentages
shuffle($percentages);

// Output the first 20 students' percentages for inspection
echo "First 20 Students' Percentages:\n";
echo implode(", ", array_slice($percentages, 0, 20)) . "\n";

// Calculate the sum and the average percentage
$totalSum = array_sum($percentages);
$averagePercentage = $totalSum / $totalStudents;

echo "Total Sum of Percentages: " . $totalSum . "\n";
echo "Average Percentage: " . number_format($averagePercentage, 2) . "%\n";

// Optional: If you need to save the result to a CSV file:
$filename = 'students_percentages.csv';
$file = fopen($filename, 'w');

// Add headers to the CSV file
fputcsv($file, ['Student ID', 'Percentage']);

// Write each student's ID and percentage to the CSV
foreach ($percentages as $index => $percentage) {
    fputcsv($file, [$index + 1, number_format($percentage, 2)]);
}

fclose($file);
echo "Percentages saved to '$filename'.\n";

?>
