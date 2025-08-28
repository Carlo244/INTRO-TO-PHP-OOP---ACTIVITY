<?php

class Course
{
    private $name;
    private $cost;

    public function __construct($name)
    {
        $this->name = $name;
        $this->cost = 1450;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getCost()
    {
        return $this->cost;
    }

}

class Student
{
    private $name;
    private $courses = [];

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function addCourse(Course $course)
    {
        $this->courses[] = $course;
    }

    public function removeCourse($courseName)
    {

        foreach ($this->courses as $key => $course) {
            if ($course->getName() === $courseName) {
                unset($this->courses[$key]);
            }
        }
        // reindex array after deletion
        $this->courses = array_values($this->courses);
    }

    // Calculate total fee
    public function getTotalFee()
    {
        $total = 0;
        foreach ($this->courses as $course) {
            $total += $course->getCost();
        }
        return $total;
    }

    // Show courses
    public function listCourses()
    {
        if (empty($this->courses)) {
            return "No courses enrolled.";
        }
        $names = [];
        foreach ($this->courses as $course) {
            $names[] = $course->getName();
        }
        return implode(", ", $names);
    }

    // Show student info
    public function showInfo()
    {
        echo "Student: " . $this->name . "\n";
        echo "Courses: " . $this->listCourses() . "\n";
        echo "Total Fee: " . $this->getTotalFee() . " PHP\n";
    }
}

// Example Usage
$student = new Student("Carlo");

// Enroll courses
$student->addCourse(new Course("Math"));
$student->addCourse(new Course("Science"));
$student->addCourse(new Course("English"));

// Remove Science
$student->removeCourse("Science");

// Show info
$student->showInfo();





?>