<?php

return [
    [
        'slug' => 'c-programming',
        'name' => 'C Programming',
        'icon' => '⚙️',
        'description' => 'Build a strong foundation in structured programming and memory-aware problem solving.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'C fundamentals', 'lesson' => 'A C program starts in main. Variables have declared types such as int and char. printf displays values, while scanf stores input through an address. Use operators and if statements to make decisions, then compile and run the program.', 'topics' => ['Program structure and compilation', 'Variables and data types', 'Input and output', 'Operators and conditions']],
            ['name' => 'Intermediate', 'focus' => 'Reusable programs', 'lesson' => 'Use loops to repeat work, and put reusable logic in functions with clear inputs and return values. Arrays and strings use zero-based indexes. Pointers hold addresses, while file operations let a program keep information between runs.', 'topics' => ['Loops and nested loops', 'Functions and scope', 'Arrays and strings', 'Pointers and file handling']],
            ['name' => 'Advanced', 'focus' => 'Memory and data structures', 'lesson' => 'Structures group related fields, while unions share storage between members. malloc requests memory and free releases it. Linked structures connect values through pointers, so check every pointer and match each allocation with a release.', 'topics' => ['Structures and unions', 'Dynamic memory allocation', 'Linked data structures', 'Debugging and safe C practices']],
        ],
        'projects' => ['Command-line calculator', 'Quiz game with score saving', 'Contact book using file storage', 'Student marks and grade analyzer'],
    ],
    [
        'slug' => 'python',
        'name' => 'Python',
        'icon' => '🐍',
        'description' => 'Learn readable Python code, useful automation, and modern programming patterns.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Python basics', 'lesson' => 'Python uses indentation to mark code blocks and lets variables refer to values without a separate type declaration. Convert input text before doing arithmetic. Conditions choose a path, and lists, tuples, and dictionaries organize related values.', 'topics' => ['Syntax and indentation', 'Variables and built-in types', 'Input, output, and operators', 'Conditions and simple collections']],
            ['name' => 'Intermediate', 'focus' => 'Functions and files', 'lesson' => 'Loops and comprehensions process collections. Functions and modules help organize reusable code. Use with when working with files, catch expected exceptions, and choose dictionaries, sets, or classes when they match the data you need.', 'topics' => ['Loops and comprehensions', 'Functions and modules', 'Files and exceptions', 'Dictionaries, sets, and classes']],
            ['name' => 'Advanced', 'focus' => 'Robust Python', 'lesson' => 'Classes model objects, generators produce values on demand, and decorators wrap functions with reusable behavior. Context managers clean up resources. Tests check expected behavior, while profiling helps find slow parts before optimizing.', 'topics' => ['Object-oriented design', 'Iterators and generators', 'Decorators and context managers', 'Testing and performance']],
        ],
        'projects' => ['Personal expense tracker', 'File organizer by file type', 'Command-line flashcard trainer', 'Text analyzer with word statistics'],
    ],
    [
        'slug' => 'java',
        'name' => 'Java',
        'icon' => '☕',
        'description' => 'Practice Java from basic syntax through object-oriented and application design.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Java foundations', 'lesson' => 'A Java program runs from a main method inside a class. Primitive types store basic values, and operators form expressions. Conditions and loops control flow. Arrays hold values of one type and use indexes that start at zero.', 'topics' => ['Classes and the main method', 'Variables and primitive types', 'Operators and conditions', 'Loops, arrays, and methods']],
            ['name' => 'Intermediate', 'focus' => 'Object-oriented Java', 'lesson' => 'Classes define fields and methods, and constructors initialize new objects. Inheritance and interfaces describe shared behavior. Exceptions handle unusual cases. Collections hold groups of values, while generics help keep their element types clear.', 'topics' => ['Classes and constructors', 'Inheritance and interfaces', 'Exceptions and file input/output', 'Collections and generics']],
            ['name' => 'Advanced', 'focus' => 'Modern Java design', 'lesson' => 'Lambdas represent small functions, and streams process collections through operations such as map and sum. Generics help reuse type-safe code. Enums restrict values to a known set. Concurrency and JVM memory need careful coordination and testing.', 'topics' => ['Streams and lambdas', 'Threads and concurrency basics', 'Design patterns', 'JVM memory and testing']],
        ],
        'projects' => ['Library lending manager', 'Bank account simulator', 'Student course planner', 'Desktop or console quiz application'],
    ],
    [
        'slug' => 'dsa',
        'name' => 'Data Structures & Algorithms',
        'icon' => '🧩',
        'description' => 'Understand how to choose data structures and reason about efficient solutions.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Core structures', 'lesson' => 'Big O describes how work grows as input grows. Arrays provide indexed access, searching finds values, and sorting arranges them. Linked lists connect nodes with references and can grow without moving one continuous block of memory.', 'topics' => ['Big O and complexity', 'Arrays and strings', 'Searching and sorting basics', 'Linked lists']],
            ['name' => 'Intermediate', 'focus' => 'Trees and problem patterns', 'lesson' => 'Stacks remove the most recently added value, while queues remove the oldest. Recursion solves a smaller version of a problem and needs a base case. Hash maps support key lookup, and trees organize values in parent-child relationships.', 'topics' => ['Stacks and queues', 'Hash maps and sets', 'Recursion and backtracking', 'Trees and binary search trees']],
            ['name' => 'Advanced', 'focus' => 'Advanced problem solving', 'lesson' => 'Graphs represent connected objects; breadth-first search explores nearby nodes first. Dynamic programming saves results for repeated subproblems. Greedy methods choose a local step, heaps expose an extreme value, and shortest-path methods track accumulated distances.', 'topics' => ['Graphs and traversal', 'Dynamic programming', 'Greedy algorithms', 'Heaps and shortest paths']],
        ],
        'projects' => ['Sorting algorithm visualizer', 'Maze solver and path finder', 'Search and sort benchmark tool', 'Prefix-based autocomplete demo'],
    ],
    [
        'slug' => 'sql-dbms',
        'name' => 'SQL & Database Systems',
        'icon' => '🗃️',
        'description' => 'Query relational data and learn how databases keep information organized and reliable.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Relational data and queries', 'lesson' => 'A relational database stores rows in tables. Primary keys identify rows, and foreign keys connect related tables. SELECT reads columns, WHERE filters rows, and INSERT, UPDATE, and DELETE change records. Use a transaction when several changes belong together.', 'topics' => ['Tables, rows, and keys', 'SELECT and filtering', 'Sorting and limiting results', 'INSERT, UPDATE, and DELETE']],
            ['name' => 'Intermediate', 'focus' => 'Combining and shaping data', 'lesson' => 'JOIN combines related rows through a condition. GROUP BY forms groups for aggregate functions such as COUNT and AVG. Subqueries let one query use another result. Indexes can speed up lookups, and query plans show how a database reads data.', 'topics' => ['JOIN types', 'Grouping and aggregate functions', 'Subqueries and views', 'Indexes and query plans']],
            ['name' => 'Advanced', 'focus' => 'Reliable database design', 'lesson' => 'Normalization reduces duplicated facts across tables. Transactions use ACID principles to keep changes reliable. Constraints protect valid data. Common table expressions organize complex queries, and EXPLAIN helps inspect a query plan before optimization.', 'topics' => ['Normalization and schema design', 'Transactions and ACID', 'Constraints and integrity', 'Query optimization and security']],
        ],
        'projects' => ['Student course registration database', 'Library inventory and lending database', 'Store sales analysis with SQL', 'Inventory and reorder tracking system'],
    ],
    [
        'slug' => 'html-css',
        'name' => 'HTML & CSS',
        'icon' => '🎨',
        'description' => 'Create accessible, responsive pages and polished interfaces for the web.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Page foundations', 'lesson' => 'HTML gives a page its structure. Use semantic elements for headings, links, forms, and content. CSS selectors choose what to style; declarations set properties and values. Labels and useful image text make interfaces easier to use.', 'topics' => ['HTML document structure', 'Text, links, and images', 'Forms and semantic elements', 'CSS selectors, colors, and spacing']],
            ['name' => 'Intermediate', 'focus' => 'Responsive layouts', 'lesson' => 'The box model determines how width, padding, and borders fit together. Flexbox and Grid arrange content. Media queries adapt a layout to screen size. Accessible forms use labels, and native buttons and links work well with keyboards.', 'topics' => ['Box model and positioning', 'Flexbox and CSS Grid', 'Responsive design and media queries', 'Accessibility and forms']],
            ['name' => 'Advanced', 'focus' => 'Scalable interface design', 'lesson' => 'Design tokens keep colors and spacing consistent. Specificity determines which CSS rule wins. Transitions and animations should support clear feedback. Responsive layouts and optimized images help pages remain usable across devices and network speeds.', 'topics' => ['Design tokens and reusable styles', 'Transitions and animations', 'Complex responsive layouts', 'Browser tools and performance']],
        ],
        'projects' => ['Personal portfolio site', 'Responsive cafe landing page', 'Accessible product catalog', 'Student dashboard interface'],
    ],
    [
        'slug' => 'computer-networks',
        'name' => 'Computer Networks',
        'icon' => '🌐',
        'description' => 'Explore how devices communicate, route traffic, and protect information.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Network foundations', 'lesson' => 'Networks connect devices through links and protocols. The OSI and TCP/IP models describe layers of work. MAC addresses identify local interfaces, while IP addresses support routing. DNS maps names to addresses before a browser requests a web page.', 'topics' => ['Network types and topologies', 'OSI and TCP/IP models', 'MAC and IP addresses', 'DNS and the web request journey']],
            ['name' => 'Intermediate', 'focus' => 'Addressing and transport', 'lesson' => 'A subnet mask separates the network part of an IPv4 address from the host part. Routers choose paths between networks. TCP provides a reliable ordered stream, while UDP sends datagrams. Port numbers identify services such as DNS and HTTPS.', 'topics' => ['IPv4 subnetting', 'TCP and UDP', 'Routing and switching basics', 'HTTP, HTTPS, and common ports']],
            ['name' => 'Advanced', 'focus' => 'Security and troubleshooting', 'lesson' => 'TLS encrypts traffic and checks a certificate for the requested host. Firewalls allow or block traffic by rules. Packet captures show what is exchanged. Compare connectivity, name lookup, ports, and retransmissions to locate a network problem.', 'topics' => ['TLS and secure communication', 'Firewalls and network security', 'Congestion and reliability', 'Packet analysis and troubleshooting']],
        ],
        'projects' => ['Network topology visualizer', 'DNS lookup command-line tool', 'Subnet planning worksheet app', 'Local network troubleshooting guide'],
    ],
    [
        'slug' => 'ai-ml',
        'name' => 'Artificial Intelligence & Machine Learning',
        'icon' => '🤖',
        'description' => 'Learn how data, models, and careful evaluation combine to solve useful problems.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'AI and data basics', 'lesson' => 'Artificial intelligence is a broad field; machine learning fits patterns from data. Features are input values, and labels are target answers. Separate training and test examples so evaluation measures how well a model handles data it has not learned from.', 'topics' => ['AI, machine learning, and deep learning', 'Data types and features', 'Training and test data', 'Simple rules and classification']],
            ['name' => 'Intermediate', 'focus' => 'Training and evaluating models', 'lesson' => 'Regression predicts numeric values, while classification selects categories. Metrics such as precision and accuracy describe different kinds of performance. Overfitting happens when a model learns training details that do not generalize. Prepare features consistently in a pipeline.', 'topics' => ['Supervised and unsupervised learning', 'Regression and classification', 'Model evaluation and overfitting', 'Feature preparation and pipelines']],
            ['name' => 'Advanced', 'focus' => 'Neural networks and responsible AI', 'lesson' => 'Neural networks combine weighted inputs through layers. Embeddings represent items as numeric vectors. Check privacy, consent, bias, and limits before use. After deployment, monitor model versions and results so changes in data do not go unnoticed.', 'topics' => ['Neural network building blocks', 'Embeddings and deep learning concepts', 'Bias, privacy, and responsible use', 'Deployment and model monitoring']],
        ],
        'projects' => ['Spam message classifier', 'Movie recommendation prototype', 'Review sentiment analyzer', 'Image classifier with a small public dataset'],
    ],
];