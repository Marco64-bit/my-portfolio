<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Tags are used to describe Website for SEO -->
    <meta charset="UTF-8">
    <title>Marco Sameh</title>
    <meta name="author" content="Marco Sameh">
    <meta name="description" content="Welcome to my portfolio">
    <meta name="keywords" content="web, html, php, portfolio">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.jpeg" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
    <!--    <style>-->
    <!--        h2{-->
    <!--            color: brown;-->
    <!--        }-->
    <!--    </style>-->
    <script defer>
        document.writeln("Internal Head JS");
    </script>
</head>
<body>
<header>
    <h1>Hello, I'm Marco</h1>
    <a href="#form">Go to form</a>
</header>
<main>
    <h2 class="cl1" id="first">About me</h2>
    <p>Aspiring <strong>Web Developer</strong></p>
    <p>this is the water formula: H<sub>2</sub>O</p>
    <p>This is the area of square: x<sup>2</sup></p>
    <p>This is the HTML description: <abbr title="Hypertext Markup Language">HTML</abbr></p>
    <h3>Quotes</h3>
    <h3>Quotes</h3><br>
    <q>This is inline quote</q>
    <!--block quote -->
    <blockquote>
        &quot;This is block quote&quot;
    </blockquote>
    <hr width="50%" align="left" color="black" size="4px">
    <h2 class="cl1">JavaScript Code Example</h2>
    <pre>
    <code>
        function hello() {
            console.log("hello");
        }

        hello();
    </code>
    </pre>
    <div id="div1">
        <h4>test</h4>
        <p>this is a test</p>
        <ol>
            <li></li>
        </ol>
        <a href="#" target="_blank">hyperlink</a>
    </div>


    <h2>Embedded Content</h2>
    <!--Iframe-->
    <iframe src="https://www.bing.com/search?pglt=419&q=html+logo&cvid=f2d2066869de4246ae999d1371577f71&gs_lcrp=EgRlZGdlKgYIABBFGDkyBggAEEUYOdIBCDE1MjBqMGoxqAIAsAIA&FORM=ANNTA1&PC=U531"
            width="400" height="400"></iframe>
    <br>
    <!--Video-->
    <h2>Video</h2>
    <video src="video.mp4" width="400" controls></video>
    <p>Hi, I'm a programmer who loves to <em>search</em> for new things. I enjoy
        <del>learning</del>
        applying new languages, frameworks, and tools that can help me create
        <ins>awesome projects.</ins>
    </p>
    <img src="marco.jpg" alt="My Profile Picture" width="200">
    <h2>Social Media</h2>
    <a href="https://github.com/Marco64-bit" target="_blank" class="link1">GitHub</a> |
    <a href="https://facebook.com" target="_blank" class="link1">Facebook</a>
    <br>
    <br>
    <!--Table-->
    <table style="border: 3px solid black;">
        <caption>Supermarket Bill</caption>
        <thead>
        <tr>
            <th>item</th>
            <th>quantity</th>
            <th>price</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>milk</td>
            <td>3</td>
            <td>50</td>
        </tr>
        <tr>
            <td>coffee</td>
            <td rowspan="2">2</td>
            <td>60</td>
        </tr>
        <tr>
            <td>jam</td>
            <td>40</td>
        </tr>
        </tbody>
        <tfoot>
        <tr>
            <td colspan="3">total is 150</td>
        </tr>
        </tfoot>
    </table>


    <br>
    <br>
    <!--Form-->
    <form method="post" id="form">
        <fieldset>
            <legend>Contact</legend>
            <label>username</label>
            <input type="text" required placeholder="Enter username">
            <br>
            <label>email</label>
            <input type="email">
            <br>
            <label>password</label>
            <input type="password">
            <br>
            <label>date</label>
            <input type="date">
            <br>
            <label>Upload file</label>
            <input type="file">
            <br>
            <input type="checkbox">
            <br>
            <input type="range"><br>
            <input type="color"><br>
            <textarea placeholder="please give a review"></textarea>
            <input type="submit" value="Send" onclick="alert('Submitted')">
            <button>Done</button>
        </fieldset>
    </form>

    <form action="submit.php" method="post" id="userForm">
        <fieldset>
            <legend>Personal Information:</legend>
            <label for="name">Name</label>
            <input type="text" name="name" id="name" placeholder="Enter your name..." required>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Enter your email..." required>
            <label for="message">Message</label>
            <textarea name="message" id="message" cols="30" rows="10" placeholder="Enter your message..."></textarea>
            <button type="submit">Send</button>
        </fieldset>
        </form>
    <h2>Flexbox</h2>
    <div id="flex-container">
        <div class="child1 child">child1</div>
        <div class="child2 child">child2</div>
        <div class="child3 child">child3</div>
        <div class="child4 child">child4</div>
    </div>
    <h2>Grid</h2>
    <div class="grid">
        <div id="header">My Header</div>
        <div id="sidebar">My Sidebar</div>
        <div id="content">My Content</div>
        <div id="footer">My Footer</div>
    </div>
    <h2>Skills</h2>
    <ul>
        <li>Java
            <ul>
                <li>Basics</li>
                <li>OOP</li>
            </ul>
        </li>
        <li class="cl2">Python</li>
        <li class="cl2">Problem Solving</li>
    </ul>
    <h2>Projects</h2>
    <ol type="i">
        <li>Shark Game</li>
        <li>ToDo List</li>
        <li>Car Rental Management System</li>
    </ol>
    <h2>I am Learning about new skills</h2>
    <dl>
        <dt>html</dt>
        <dd>build the structure of website</dd>
        <dt>css</dt>
        <dd>add style</dd>
    </dl>
    <p class="overflow">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ab aspernatur, aut consequuntur esse
        explicabo, iste minima minus numquam quia quo, saepe totam? Aliquam facilis impedit libero nihil nulla rerum
        sit. Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias aspernatur aut autem dignissimos, dolor eos
        incidunt nam nihil praesentium quae sapiente soluta, temporibus, voluptas. Doloribus earum exercitationem
        expedita repellat. Veniam! Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aut autem dicta dolor
        dolore, error eveniet ex fuga id illo minus molestiae nulla officia pariatur perferendis perspiciatis quibusdam
        sequi tenetur velit?</p>
</main>
<footer>
    <p>copyright &copy; </p>
</footer>
<script src="main.js"></script>
</body>
</html>