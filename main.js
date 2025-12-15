// ---------------- Week 7 -----------------
console.log("---------------- Week 7 -----------------");

// Writing line in Document (root)
document.writeln("This is external js file");

// Non-Strict Comparison vs Strict Comparison
console.log("Equality Comparison");
console.log(3 == "3");
console.log("Strict Comparison");
console.log(3 === "3");

console.log("If, Else if, Else Condition");
var temp = 30;
if (temp >= 100) {
    console.log("boiling");
} else if (temp < 100 && temp >= 60) {
    console.log("warm");
} else {
    console.log("cold");
}
console.log("If, Else Condition");
var my_status;
if (temp >= 100) {
    my_status = "boiling";
    console.log(my_status);
} else {
    my_status = "not boiling";
    console.log(my_status);
}

console.log("Ternary Operator");
var s = (temp >= 100) ? "boiling" : "not boiling";
console.log(s);

var day = 2;
console.log("Switch case")
switch (day) {
    case 1:
        console.log("sunday");
        break;
    case 2:
        console.log("monday");
        break;
    case 3:
        console.log("tuesday");
        break;
    case 4:
        console.log("wednesday");
        break;
    case 5:
        console.log("thursday");
        break;
    case 6:
        console.log("friday");
        break;
    case 7:
        console.log("saturday");
        break;
    default:
        console.log("Day not found");
}

console.log("for loop");
for (var c = 0; c < 4; c++) {
    console.log(c);
}

console.log("while loop")
var u = 0;
while (u < 4) {
    console.log(c);
    u++;
}

let w = 5;
console.log("do while will run once then check condition");
do {
    console.log(w);
    w--;
} while (w > 0)

// ---------------- Week 8 -----------------
console.log("---------------- Week 8 -----------------");
console.log("new lab");

// Function definition
function welcome() {
    console.log("Welcome");
}

// Call function to execute it
welcome();

// Function with two parameters which have default
function add(n1 = 2, n2 = 7) {
    // result of sum of two numbers
    return n1 + n2;
}

console.log(add(2, 2));

// Function Expression
let y = function () {
    console.log("This is function Expression");
}

y();

// Function calls another function
function callAnotherFn(fn) {
    console.log("This is the call another function function");
    fn();
}

// Anonymous Function passed as argument
callAnotherFn(function () {
    console.log("This is Anonymous Function");
});

/*If declared in function
var has function scope
let has local scope
 */
// var x = function (){
//     var s = "hello s";
//     let w = "hello w";
// }
//
// console.log(s);
// console.log(w);

/* if declared in block
    var has global scope
    let has block scope
*/
// {
//     var i = "hello i";
//     let s = "hello s";
// }
//
// console.log(i);
// console.log(s);

var arr = [100, 20, 30, 70, "name", "string"];
// Print Array
console.log(arr);

// Replace string with 500
arr[5] = 500;
console.log(arr);

// Print the count of all elements in array
console.log(arr.length);

// Remove last element of array
arr.pop();
console.log(arr);

// Add last element to the array
arr.push(900, 800);
console.log(arr);

var arr = [100, 20, 30, 70, "name", "string"];
// Splice starts from index, delete count from start, and replace it with new items
arr.splice(4, 2, "sara");
console.log(arr);

// ---------------- Week 9 -----------------

console.log("---------------- Week 9 -----------------");

// Concatenate two arrays into one array
let arr1 = [3, 5, 7];
let arr2 = [4, 9, 0];
let newArr = arr1.concat(arr2);
console.log(newArr);

// join two arrays with separator into one string
let arr3 = ["welcome", "Ali", "and", "Sara"];
let str = arr3.join(' ');
console.log(str);

// Sort String array alphabetically
let strArr = ["apple", "line", "fine", "banana"];
strArr.sort();
console.log(strArr);

// Sort Number array descendingly
let arr5 = [10, 2, 5];
arr5.sort((a, b) => b - a);
console.log(arr5);

// Iterate array through for loop
for (var i = 0; i < strArr.length; i++) {
    console.log(strArr[i]);
}

// Iterate array through foreach loop
strArr.forEach((element) => console.log(element));

// Iterate array through for of loop
for (var element of strArr) {
    console.log(element);
}

// Document Object Model (DOM)
// Get Element by ID
var obj1 = document.getElementById("first");
console.log(obj1);

// Get Elements by class name
var obj2 = document.getElementsByClassName("child")[2];
console.log(obj2);

// Get Elements by Tag Name
var obj3 = document.getElementsByTagName("h2")[3];
console.log(obj3);

// Get Element by query selector
var obj4 = document.querySelector("#flex-container");
console.log(obj4);

// Modify content of element by innerHTML
obj1.innerHTML = "First <a href='#' >test</a>";

// Modify attribute of element by
var obj5 = document.getElementsByTagName("input")[0];
obj5.setAttribute("placeholder", "Name");
obj5.setAttribute("value", "sara");

obj4.style.backgroundColor = "white";

var obj7 = document.getElementsByTagName("button")[0];
obj7.addEventListener("click", () => {
    alert("done");
});

// ---------------- Week 10 -----------------
console.log("---------------- Week 10 -----------------");

let person = {
    name: "sara",
    age: 30,
    welcome: function () {
        console.log("Welcome " + this.name);
    }
};
console.log(person.name);

person.age = 26;
console.log(person.age);

console.log(person);

person.major = "cs";
console.log(person.major);

delete person.age;
console.log(person);

console.log(Object.keys(person));
console.log(Object.values(person));
console.log(Object.entries(person));

let person2 = {};
Object.assign(person2, person, {department: "IT"});
console.log(person2);

person.welcome();

function Person(name, age) {
    this.name = name;
    this.age = age;
}

let p1 = new Person("Mai", 25);
console.log(p1.name);

let p2 = new Person("Marco", 21);

let a = new Array(1, 2, 3);
console.log(Array.prototype);

function Animal(name) {
    this.name = name;
}

Animal.prototype.sound = function () {
    console.log(this.name + " makes a sound");
}

console.log(Animal.prototype);

function Dog(name) {
    Animal.call(this, name);
}

Dog.prototype = Object.create(Animal.prototype);

let d = new Dog("puppy");
d.sound();

class AnimalClass {
    constructor(name) {
        this.name = name;
    }

    sound() {
        console.log(this.name + " makes a sound");
    }
}

class DogClass extends AnimalClass {
    constructor(name, type) {
        super(name);
        this.type = type;
    }

    sound() {
        console.log(this.name + " barks");
    }

    getInfo() {
        console.log("Name: " + this.name + "\nType: " + this.type);
    }
}

let d1 = new DogClass("Spike", "Normal");
d1.sound();
d1.getInfo();

let str_obj = JSON.stringify(person);

console.log(str_obj);

let obj_str = JSON.parse(str_obj);
console.log(obj_str);