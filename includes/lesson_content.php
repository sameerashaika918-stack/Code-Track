<?php

// Short explanations and examples for every topic in the learning catalog.
return [
    'c-programming' => [
        1 => [
            'Program structure and compilation' => ['A C source file includes libraries, then defines main(), where the program begins. A compiler checks the source and creates a runnable program.', "#include <stdio.h>\nint main(void) {\n    puts(\"Hello, CodeTrack!\");\n    return 0;\n}"],
            'Variables and data types' => ['A variable is a named place for a value. Choose a type that fits the value, such as int for whole numbers, double for decimal numbers, and char for one character.', "int age = 20;\ndouble price = 12.5;\nchar grade = 'A';"],
            'Input and output' => ['Use printf() to show text or values. Use scanf() to read input; most variables need & so scanf can store the value at that variable’s address.', "int age;\nprintf(\"Age? \");\nscanf(\"%d\", &age);\nprintf(\"You entered %d\\n\", age);"],
            'Operators and conditions' => ['Arithmetic operators calculate values, comparison operators compare them, and if/else chooses a path based on a true or false condition.', "int score = 75;\nif (score >= 50) {\n    puts(\"Pass\");\n} else {\n    puts(\"Try again\");\n}"],
        ],
        2 => [
            'Loops and nested loops' => ['A loop repeats work while a condition is true or for each item in a range. A nested loop is a loop inside another loop.', "for (int row = 1; row <= 2; row++) {\n    for (int col = 1; col <= 3; col++) {\n        printf(\"*\");\n    }\n    printf(\"\\n\");\n}"],
            'Functions and scope' => ['A function names reusable work and can receive parameters and return a result. A variable declared inside a function is local to that function.', "int add(int a, int b) {\n    return a + b;\n}\nint total = add(3, 4);"],
            'Arrays and strings' => ['An array stores multiple values of one type in order, using indexes that start at zero. A C string is a char array ending with the null character \\0.', "int marks[3] = {80, 90, 75};\nchar name[] = \"Sam\";\nprintf(\"%d %s\\n\", marks[0], name);"],
            'Pointers and file handling' => ['A pointer stores an address; * reads or changes the value at that address. File functions such as fopen() open a file, and fclose() releases it when finished.', "int score = 10;\nint *scorePtr = &score;\nFILE *file = fopen(\"notes.txt\", \"w\");\nif (file != NULL) { fclose(file); }"],
        ],
        3 => [
            'Structures and unions' => ['A struct groups fields that each have their own storage. A union lets different fields share the same memory, so only the most recently written member should be read.', "struct Point { int x; int y; };\nstruct Point p = {2, 5};\nprintf(\"%d\\n\", p.x);"],
            'Dynamic memory allocation' => ['malloc() requests memory while a program runs and returns a pointer, or NULL if it fails. Release successfully allocated memory with free() when it is no longer needed.', "int *values = malloc(3 * sizeof *values);\nif (values != NULL) {\n    values[0] = 7;\n    free(values);\n}"],
            'Linked data structures' => ['A linked list stores each value in a node whose pointer refers to the next node. The final node uses NULL to mark the end.', "struct Node { int value; struct Node *next; };\nstruct Node second = {8, NULL};\nstruct Node first = {3, &second};"],
            'Debugging and safe C practices' => ['Check return values, initialize variables, and keep array indexes within bounds. A debugger lets you pause execution and inspect values one step at a time.', "int values[2] = {4, 9};\nfor (int i = 0; i < 2; i++) {\n    printf(\"%d\\n\", values[i]);\n}"],
        ],
    ],
    'python' => [
        1 => [
            'Syntax and indentation' => ['Python uses indentation to show which statements belong to a block. A colon starts blocks such as functions and if statements.', "def greet(name):\n    if name:\n        print(f\"Hello, {name}!\")\n\ngreet(\"Sam\")"],
            'Variables and built-in types' => ['A variable is a name that refers to a value; Python infers its type at runtime. Common built-in types include int, float, str, and bool.', "age = 20          # int\nprice = 12.5      # float\nname = \"Sam\"      # str\nis_ready = True   # bool"],
            'Input, output, and operators' => ['input() reads text and print() displays a result. Convert input to a number before arithmetic; operators include +, -, *, /, //, and %.', "number = int(input(\"Number: \"))\nprint(number * 2)"],
            'Conditions and simple collections' => ['if/elif/else chooses a branch. Lists keep ordered items, tuples are ordered and fixed, and dictionaries connect keys to values.', "scores = [72, 88]\nif scores[0] >= 50:\n    result = {\"status\": \"pass\"}\nelse:\n    result = {\"status\": \"retry\"}"],
        ],
        2 => [
            'Loops and comprehensions' => ['for visits items in a sequence, while repeats as long as a condition stays true. A comprehension builds a collection from a compact loop.', "squares = [n * n for n in range(1, 4)]\nprint(squares)  # [1, 4, 9]"],
            'Functions and modules' => ['Use def to define reusable behavior and return to send a result back. A module is a Python file whose functions can be imported elsewhere.', "def area(width, height):\n    return width * height\n\nprint(area(3, 4))"],
            'Files and exceptions' => ['Use with open(...) so a file is closed automatically. Handle expected errors with try/except, such as a missing file.', "try:\n    with open(\"notes.txt\", encoding=\"utf-8\") as file:\n        text = file.read()\nexcept FileNotFoundError:\n    text = \"No notes yet\""],
            'Dictionaries, sets, and classes' => ['A dictionary maps unique keys to values, while a set keeps unique items. A class defines the data and behavior that its objects share.', "class Student:\n    def __init__(self, name):\n        self.name = name\n\nstudents = {\"Asha\": Student(\"Asha\")}\nsubjects = {\"C\", \"Python\"}"],
        ],
        3 => [
            'Object-oriented design' => ['Object-oriented design groups state and behavior in classes. Keep each class focused and expose methods that describe what its objects can do.', "class Counter:\n    def __init__(self):\n        self.value = 0\n\n    def increment(self):\n        self.value += 1"],
            'Iterators and generators' => ['An iterator provides one item at a time. A generator function uses yield to produce values lazily without building the whole sequence first.', "def even_numbers(limit):\n    for number in range(limit):\n        if number % 2 == 0:\n            yield number\n\nprint(list(even_numbers(5)))"],
            'Decorators and context managers' => ['A decorator wraps a function to add reusable behavior. A context manager uses with to set up and reliably clean up a resource.', "from contextlib import contextmanager\n\n@contextmanager\ndef opened(path):\n    file = open(path, encoding=\"utf-8\")\n    try:\n        yield file\n    finally:\n        file.close()"],
            'Testing and performance' => ['Tests compare actual results with expected results. Measure performance before optimizing so effort focuses on the slow part.', "def double(value):\n    return value * 2\n\nassert double(4) == 8"],
        ],
    ],
    'java' => [
        1 => [
            'Classes and the main method' => ['A Java class groups code, and the main method is the usual starting point for a simple application. System.out.println() displays a line.', "public class Main {\n    public static void main(String[] args) {\n        System.out.println(\"Hello, CodeTrack!\");\n    }\n}"],
            'Variables and primitive types' => ['Declare a variable with its type before using it. Java primitive types include int, double, char, and boolean.', "int age = 20;\ndouble price = 12.5;\nchar grade = 'A';\nboolean active = true;"],
            'Operators and conditions' => ['Operators calculate values and compare them. if/else runs one branch based on a boolean condition.', "int score = 75;\nif (score >= 50) {\n    System.out.println(\"Pass\");\n} else {\n    System.out.println(\"Retry\");\n}"],
            'Loops, arrays, and methods' => ['A loop repeats statements, an array stores a fixed-length sequence of one type, and a method packages reusable behavior.', "static int sum(int[] values) {\n    int total = 0;\n    for (int value : values) total += value;\n    return total;\n}"],
        ],
        2 => [
            'Classes and constructors' => ['A class defines fields and methods for objects. A constructor runs when new creates an object and can set its starting state.', "class Book {\n    String title;\n    Book(String title) { this.title = title; }\n}\nBook book = new Book(\"Algorithms\");"],
            'Inheritance and interfaces' => ['Inheritance lets a class extend another class. An interface describes methods a class agrees to implement.', "interface Printable { void print(); }\nclass Report implements Printable {\n    public void print() { System.out.println(\"Report\"); }\n}"],
            'Exceptions and file input/output' => ['Exceptions represent problems that interrupt normal work. try-with-resources closes a file resource even when an exception occurs.', "try (var reader = java.nio.file.Files.newBufferedReader(java.nio.file.Path.of(\"notes.txt\"))) {\n    System.out.println(reader.readLine());\n} catch (java.io.IOException error) {\n    System.out.println(\"Could not read file\");\n}"],
            'Collections and generics' => ['Collections such as List and Set hold groups of objects. Generics specify the element type so the compiler can catch mismatched values.', "java.util.List<String> names = new java.util.ArrayList<>();\nnames.add(\"Asha\");\nString first = names.get(0);"],
        ],
        3 => [
            'Streams and lambdas' => ['A lambda is a short function value. Streams pass collection items through operations such as filter and map to produce a result.', "var squares = java.util.List.of(1, 2, 3).stream()\n    .map(n -> n * n)\n    .toList();"],
            'Threads and concurrency basics' => ['A thread runs a sequence of work independently. Shared mutable data needs coordination so simultaneous changes do not conflict.', "Thread worker = new Thread(() -> System.out.println(\"Work started\"));\nworker.start();\nworker.join();"],
            'Design patterns' => ['A design pattern is a reusable way to solve a common design problem. Choose a simple pattern only when it makes responsibilities clearer.', "interface Notifier { void send(String message); }\nclass EmailNotifier implements Notifier {\n    public void send(String message) { System.out.println(message); }\n}"],
            'JVM memory and testing' => ['The JVM manages objects in heap memory and cleans unreachable objects with garbage collection. Unit tests check small pieces of behavior with known inputs and outputs.', "@Test\nvoid addsTwoNumbers() {\n    assertEquals(5, Calculator.add(2, 3));\n}"],
        ],
    ],
    'dsa' => [
        1 => [
            'Big O and complexity' => ['Big O describes how an algorithm’s work or storage grows with input size. A single pass is commonly O(n); two nested passes are commonly O(n²).', "for (int value : values) {\n    print(value); // one pass: O(n)\n}"],
            'Arrays and strings' => ['Arrays store indexed values contiguously, and strings represent sequences of characters. Reading an array item by index is O(1); scanning for a match is O(n).', "int[] numbers = {4, 7, 9};\nint first = numbers[0];\nString word = \"code\";"],
            'Searching and sorting basics' => ['Linear search checks items one at a time. Binary search repeatedly halves a sorted range, while sorting arranges items by an ordering rule.', "int index = java.util.Arrays.binarySearch(new int[]{2, 5, 8, 11}, 8);"],
            'Linked lists' => ['A linked list connects nodes with references instead of keeping every item in one array. Inserting after a known node is constant time, but finding a position requires walking the list.', "class Node { int value; Node next; }\nNode first = new Node();\nfirst.value = 4;"],
        ],
        2 => [
            'Stacks and queues' => ['A stack uses last-in, first-out order; a queue uses first-in, first-out order. These rules fit undo actions and waiting lines.', "stack.push(\"A\");\nString latest = stack.pop();\nqueue.offer(\"first\");\nString next = queue.poll();"],
            'Hash maps and sets' => ['A hash map associates keys with values for fast average lookup. A set stores unique values and is useful for checking whether an item has appeared.', "Map<String, Integer> ages = new HashMap<>();\nages.put(\"Asha\", 20);\nSet<String> visited = new HashSet<>();"],
            'Recursion and backtracking' => ['Recursion solves a problem by calling the same method on a smaller input; a base case stops the calls. Backtracking explores a choice, then undoes it when trying another path.', "int factorial(int n) {\n    if (n <= 1) return 1;\n    return n * factorial(n - 1);\n}"],
            'Trees and binary search trees' => ['A tree connects nodes in parent-child relationships. In a binary search tree, smaller values go left and larger values go right, allowing search by choosing one branch at each step.', "class Node { int value; Node left, right; }\n// if target < node.value, search node.left"],
        ],
        3 => [
            'Graphs and traversal' => ['A graph contains vertices connected by edges. Breadth-first search uses a queue to visit nodes in increasing number of edges from a start node.', "queue.add(start);\nwhile (!queue.isEmpty()) {\n    Node node = queue.remove();\n    visit(node);\n}"],
            'Dynamic programming' => ['Dynamic programming saves results of overlapping smaller problems so the same calculation is not repeated. A table can build the answer from known base cases.', "dp[0] = 0; dp[1] = 1;\nfor (int i = 2; i <= n; i++) {\n    dp[i] = dp[i - 1] + dp[i - 2];\n}"],
            'Greedy algorithms' => ['A greedy algorithm makes the best-looking local choice at each step. It is correct only when the problem’s structure guarantees those choices lead to an overall best answer.', "int[] coins = {10, 5, 1};\nfor (int coin : coins) {\n    int count = amount / coin;\n    amount %= coin;\n}"],
            'Heaps and shortest paths' => ['A heap keeps the smallest or largest priority item easy to retrieve. Dijkstra’s algorithm uses a min-priority queue to grow shortest known distances when edge weights are non-negative.', "PriorityQueue<Node> pending = new PriorityQueue<>(Comparator.comparingInt(n -> n.distance));\npending.offer(start);"],
        ],
    ],
    'sql-dbms' => [
        1 => [
            'Tables, rows, and keys' => ['A table stores records in rows and named fields in columns. A primary key uniquely identifies a row; a foreign key refers to a row in another table.', "CREATE TABLE students (\n  id INT PRIMARY KEY,\n  name VARCHAR(80) NOT NULL\n);"],
            'SELECT and filtering' => ['SELECT chooses which columns to read, and WHERE keeps only rows matching a condition. Use placeholders in application code for values supplied by a user.', "SELECT name, grade\nFROM students\nWHERE grade >= 80;"],
            'Sorting and limiting results' => ['ORDER BY sorts results; add DESC for descending order. LIMIT restricts how many rows are returned.', "SELECT name, grade\nFROM students\nORDER BY grade DESC\nLIMIT 5;"],
            'INSERT, UPDATE, and DELETE' => ['INSERT adds rows, UPDATE changes matching rows, and DELETE removes them. Always check the WHERE condition before changing or removing data.', "INSERT INTO students (id, name) VALUES (1, 'Asha');\nUPDATE students SET name = 'Asha R.' WHERE id = 1;"],
        ],
        2 => [
            'JOIN types' => ['A JOIN combines rows from related tables. INNER JOIN keeps matches; LEFT JOIN keeps every row from the left table and fills unmatched right-side columns with NULL.', "SELECT students.name, courses.title\nFROM students\nLEFT JOIN courses ON courses.student_id = students.id;"],
            'Grouping and aggregate functions' => ['GROUP BY forms groups with the same value. Aggregate functions such as COUNT, AVG, MIN, and MAX summarize each group.', "SELECT course_id, COUNT(*) AS student_count\nFROM enrollments\nGROUP BY course_id;"],
            'Subqueries and views' => ['A subquery is a query inside another query. A view gives a saved name to a query so it can be reused like a virtual table.', "SELECT name FROM students\nWHERE id IN (SELECT student_id FROM enrollments);\n\nCREATE VIEW active_students AS SELECT id, name FROM students WHERE active = 1;"],
            'Indexes and query plans' => ['An index helps the database find rows without scanning every row, but uses storage and can slow writes. EXPLAIN shows the plan the database expects to use.', "CREATE INDEX idx_students_email ON students(email);\nEXPLAIN SELECT id FROM students WHERE email = 'a@example.com';"],
        ],
        3 => [
            'Normalization and schema design' => ['Normalization separates facts into related tables to reduce duplication and update mistakes. Use keys to connect the tables and keep each fact in one appropriate place.', "CREATE TABLE courses (id INT PRIMARY KEY, title VARCHAR(100));\nCREATE TABLE enrollments (student_id INT, course_id INT, PRIMARY KEY (student_id, course_id));"],
            'Transactions and ACID' => ['A transaction groups database operations. ACID means atomicity, consistency, isolation, and durability; commit keeps the changes and rollback cancels them.', "START TRANSACTION;\nUPDATE accounts SET balance = balance - 10 WHERE id = 1;\nUPDATE accounts SET balance = balance + 10 WHERE id = 2;\nCOMMIT;"],
            'Constraints and integrity' => ['Constraints make invalid data harder to store. NOT NULL, UNIQUE, CHECK, and foreign keys protect required values and relationships.', "CREATE TABLE enrollments (\n  student_id INT NOT NULL,\n  course_id INT NOT NULL,\n  UNIQUE (student_id, course_id)\n);"],
            'Query optimization and security' => ['Use an execution plan to locate expensive scans and joins before changing a query. Give database accounts only the permissions they need and pass values through prepared statements.', "\$stmt = \$conn->prepare('SELECT name FROM students WHERE id = ?');\n\$stmt->bind_param('i', \$studentId);\n\$stmt->execute();"],
        ],
    ],
    'html-css' => [
        1 => [
            'HTML document structure' => ['HTML elements describe the content structure of a web page. The doctype and html, head, and body elements form the basic document.', "<!doctype html>\n<html lang=\"en\">\n<head><title>My page</title></head>\n<body><h1>Hello</h1></body>\n</html>"],
            'Text, links, and images' => ['Use headings and paragraphs for text, anchors for navigation, and images for visual content. Give meaningful images alternative text so screen readers can describe them.', "<h1>My portfolio</h1>\n<p>Welcome!</p>\n<a href=\"projects.html\">Projects</a>\n<img src=\"profile.jpg\" alt=\"Sam coding\">"],
            'Forms and semantic elements' => ['Forms collect user input. Pair a label with each control, and choose semantic elements such as main, nav, and button for their intended purpose.', "<form>\n  <label for=\"email\">Email</label>\n  <input id=\"email\" type=\"email\">\n  <button type=\"submit\">Join</button>\n</form>"],
            'CSS selectors, colors, and spacing' => ['A CSS selector chooses elements, and declarations set properties. Use colors, margins, and padding to make content readable and spaced consistently.', "h1 { color: #3454d1; }\n.card { padding: 1rem; margin-block: 1rem; }"],
        ],
        2 => [
            'Box model and positioning' => ['Every element has content, padding, border, and margin. Positioning properties control how an element is placed relative to its normal position or a containing block.', "* { box-sizing: border-box; }\n.card { padding: 1rem; border: 1px solid #ccc; margin: 1rem; }"],
            'Flexbox and CSS Grid' => ['Flexbox arranges items along one main axis; Grid arranges items in rows and columns. Both can adapt as the available space changes.', ".row { display: flex; gap: 1rem; }\n.cards { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }"],
            'Responsive design and media queries' => ['Responsive design lets content fit different screens. A media query applies styles only when a condition such as a maximum viewport width is met.', "img { max-width: 100%; }\n@media (max-width: 600px) {\n  .cards { grid-template-columns: 1fr; }\n}"],
            'Accessibility and forms' => ['Accessible forms have visible labels, clear instructions, and useful error messages. Keyboard focus should remain visible, and controls should be native when possible.', "<label for=\"name\">Name</label>\n<input id=\"name\" name=\"name\" required>\n<button type=\"submit\">Save</button>"],
        ],
        3 => [
            'Design tokens and reusable styles' => ['Design tokens store shared values such as colors and spacing in custom properties. Reusable classes make pages more consistent and easier to update.', ":root { --brand: #3454d1; --space: 1rem; }\n.button { background: var(--brand); padding: var(--space); }"],
            'Transitions and animations' => ['A transition smoothly changes a property after a state change. Use motion sparingly and respect reduced-motion preferences.', ".button { transition: transform 160ms ease; }\n.button:hover { transform: translateY(-2px); }\n@media (prefers-reduced-motion: reduce) { .button { transition: none; } }"],
            'Complex responsive layouts' => ['Combine Grid, flexible sizing, and minmax() to build layouts that reshape naturally. Avoid fixed widths that force horizontal scrolling on small screens.', ".layout { display: grid; grid-template-columns: 16rem minmax(0, 1fr); gap: 1rem; }\n@media (max-width: 700px) { .layout { grid-template-columns: 1fr; } }"],
            'Browser tools and performance' => ['Browser developer tools help inspect styles, accessibility, and network requests. Compress images and remove unused work to improve page loading.', "<img src=\"cover.webp\" loading=\"lazy\" width=\"640\" height=\"360\" alt=\"Project cover\">"],
        ],
    ],
    'computer-networks' => [
        1 => [
            'Network types and topologies' => ['A LAN connects devices in a limited area, while a WAN connects networks over larger distances. A topology describes how devices and links are arranged.', "Device A ── Switch ── Device B\n             │\n          Router ── Internet"],
            'OSI and TCP/IP models' => ['Layered models divide network communication into jobs. The OSI model has seven layers; TCP/IP groups the practical protocols used by the internet into fewer layers.', "Application: HTTP\nTransport: TCP\nInternet: IP\nLink: Ethernet or Wi-Fi"],
            'MAC and IP addresses' => ['A MAC address identifies a network interface on a local link. An IP address identifies a device’s network location so routers can forward packets.', "MAC: 08:00:27:12:34:56\nIPv4: 192.168.1.20\nIPv6: 2001:db8::20"],
            'DNS and the web request journey' => ['DNS looks up the IP address associated with a domain name. A browser then connects to that server and sends an HTTP request for a resource.', "Browser asks DNS: example.com\nDNS replies: 93.184.216.34\nBrowser requests: GET /"],
        ],
        2 => [
            'IPv4 subnetting' => ['An IPv4 subnet prefix identifies the network bits; the remaining bits identify hosts in that subnet. CIDR notation writes the prefix length after a slash.', "192.168.1.25/24\nNetwork: 192.168.1.0\nHost part: 25"],
            'TCP and UDP' => ['TCP establishes an ordered, reliable byte stream with retransmission. UDP sends independent datagrams with less built-in delivery coordination.', "TCP: web page transfer needs ordered data\nUDP: live voice can favor low delay"],
            'Routing and switching basics' => ['A switch forwards local frames using MAC addresses. A router forwards packets between IP networks using its routing table.', "PC ── Switch ── Router ── Other network\nSwitch looks at: destination MAC\nRouter looks at: destination IP"],
            'HTTP, HTTPS, and common ports' => ['HTTP describes requests and responses for web resources; HTTPS protects that exchange with TLS. A port number helps a computer deliver traffic to the right service.', "https://example.com:443/\nHTTP: commonly port 80\nHTTPS: commonly port 443"],
        ],
        3 => [
            'TLS and secure communication' => ['TLS encrypts data in transit and authenticates a server using its certificate. The browser checks that the certificate matches the requested host and is trusted.', "ClientHello → Server certificate\nBrowser verifies host and trust\nEncrypted application data follows"],
            'Firewalls and network security' => ['A firewall applies rules to allow or block network traffic. Use narrow rules, keep systems updated, and avoid exposing services that are not needed.', "Allow: TCP 443 to web server\nBlock: unexpected inbound ports"],
            'Congestion and reliability' => ['Congestion occurs when traffic exceeds available capacity, causing queues and delay. Protocols such as TCP react to loss and acknowledgements to improve reliable delivery.', "Send packet → ACK received: continue\nNo ACK / loss: retransmit"],
            'Packet analysis and troubleshooting' => ['A packet capture records network traffic for analysis. Check the source and destination, protocol, timing, and errors while respecting privacy and only inspecting traffic you are allowed to examine.', "Capture filter example: tcp port 443\nCheck: DNS result → connection → TLS"],
        ],
    ],
    'ai-ml' => [
        1 => [
            'AI, machine learning, and deep learning' => ['AI is the broad goal of making computers perform tasks that appear intelligent. Machine learning learns patterns from examples, and deep learning uses multi-layer neural networks.', "AI\n└─ Machine learning\n   └─ Deep learning"],
            'Data types and features' => ['A feature is an input used by a model. Features can be numbers, categories, or text, and should be prepared consistently before training and prediction.', "features = [[18, 0], [21, 1], [16, 0]]\n# age and a category encoded as 0 or 1"],
            'Training and test data' => ['Training data teaches a model; test data checks its performance on examples held aside. Keep test examples separate so the score is a fair check of generalization.', "from sklearn.model_selection import train_test_split\nX_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=7)"],
            'Simple rules and classification' => ['A rule can assign a category using a condition. A classifier learns how to choose among categories from labeled examples.', "def classify(score):\n    return \"pass\" if score >= 50 else \"retry\""],
        ],
        2 => [
            'Supervised and unsupervised learning' => ['Supervised learning uses examples with known answers. Unsupervised learning looks for structure in data without target labels.', "# supervised: rows have target labels y\nmodel.fit(X_train, y_train)\n\n# unsupervised: find groups in X\nclusters = algorithm.fit_predict(X)"],
            'Regression and classification' => ['Regression predicts a numeric amount; classification predicts a category. Choose the model and evaluation measure to match the type of answer needed.', "regression_prediction = 23.5  # temperature\nclass_prediction = \"sunny\"  # category"],
            'Model evaluation and overfitting' => ['Evaluate with data that was not used to fit the model. Overfitting means training performance is high but performance on new data is weaker.', "train_score = model.score(X_train, y_train)\ntest_score = model.score(X_test, y_test)\nprint(train_score, test_score)"],
            'Feature preparation and pipelines' => ['Feature preparation turns raw inputs into consistent model inputs. A pipeline applies the same preparation steps during training and future predictions.', "from sklearn.pipeline import make_pipeline\nfrom sklearn.preprocessing import StandardScaler\npipe = make_pipeline(StandardScaler(), estimator)\npipe.fit(X_train, y_train)"],
        ],
        3 => [
            'Neural network building blocks' => ['A neural network combines weighted inputs, bias values, and activation functions across layers. Training adjusts weights to reduce a loss measure.', "z = weights @ inputs + bias\nactivation = max(0, z)  # ReLU for one value"],
            'Embeddings and deep learning concepts' => ['An embedding maps an item to a vector so related items can have similar representations. Deep models learn layered representations from data.', "# Similar items can have nearby vectors\nvector_a = [0.2, 0.7, 0.1]\nvector_b = [0.3, 0.6, 0.1]"],
            'Bias, privacy, and responsible use' => ['Check whether data represents the people affected and whether the model’s errors fall unevenly across groups. Protect personal data and explain important limits of use.', "# Compare error rates for relevant groups\nfor group in groups:\n    report(group, model_errors[group])"],
            'Deployment and model monitoring' => ['Deployment makes a model available for use. Monitor service health and prediction quality over time because new data can differ from training data.', "prediction = model.predict(new_batch)\nlog_metric(\"prediction_count\", len(prediction))\nalert_if_quality_drops()"],
        ],
    ],
];
