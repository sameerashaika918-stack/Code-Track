<?php

return [
    [
        'slug' => 'c-programming',
        'name' => 'C Programming',
        'icon' => '⚙️',
        'description' => 'Build a strong foundation in structured programming and memory-aware problem solving.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'C fundamentals', 'topics' => ['Program structure and compilation', 'Variables and data types', 'Input and output', 'Operators and conditions']],
            ['name' => 'Intermediate', 'focus' => 'Reusable programs', 'topics' => ['Loops and nested loops', 'Functions and scope', 'Arrays and strings', 'Pointers and file handling']],
            ['name' => 'Advanced', 'focus' => 'Memory and data structures', 'topics' => ['Structures and unions', 'Dynamic memory allocation', 'Linked data structures', 'Debugging and safe C practices']],
        ],
        'projects' => ['Command-line calculator', 'Quiz game with score saving', 'Contact book using file storage', 'Student marks and grade analyzer'],
    ],
    [
        'slug' => 'python',
        'name' => 'Python',
        'icon' => '🐍',
        'description' => 'Learn readable Python code, useful automation, and modern programming patterns.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Python basics', 'topics' => ['Syntax and indentation', 'Variables and built-in types', 'Input, output, and operators', 'Conditions and simple collections']],
            ['name' => 'Intermediate', 'focus' => 'Functions and files', 'topics' => ['Loops and comprehensions', 'Functions and modules', 'Files and exceptions', 'Dictionaries, sets, and classes']],
            ['name' => 'Advanced', 'focus' => 'Robust Python', 'topics' => ['Object-oriented design', 'Iterators and generators', 'Decorators and context managers', 'Testing and performance']],
        ],
        'projects' => ['Personal expense tracker', 'File organizer by file type', 'Command-line flashcard trainer', 'Text analyzer with word statistics'],
    ],
    [
        'slug' => 'java',
        'name' => 'Java',
        'icon' => '☕',
        'description' => 'Practice Java from basic syntax through object-oriented and application design.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Java foundations', 'topics' => ['Classes and the main method', 'Variables and primitive types', 'Operators and conditions', 'Loops, arrays, and methods']],
            ['name' => 'Intermediate', 'focus' => 'Object-oriented Java', 'topics' => ['Classes and constructors', 'Inheritance and interfaces', 'Exceptions and file input/output', 'Collections and generics']],
            ['name' => 'Advanced', 'focus' => 'Modern Java design', 'topics' => ['Streams and lambdas', 'Threads and concurrency basics', 'Design patterns', 'JVM memory and testing']],
        ],
        'projects' => ['Library lending manager', 'Bank account simulator', 'Student course planner', 'Desktop or console quiz application'],
    ],
    [
        'slug' => 'dsa',
        'name' => 'Data Structures & Algorithms',
        'icon' => '🧩',
        'description' => 'Understand how to choose data structures and reason about efficient solutions.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Core structures', 'topics' => ['Big O and complexity', 'Arrays and strings', 'Searching and sorting basics', 'Linked lists']],
            ['name' => 'Intermediate', 'focus' => 'Trees and problem patterns', 'topics' => ['Stacks and queues', 'Hash maps and sets', 'Recursion and backtracking', 'Trees and binary search trees']],
            ['name' => 'Advanced', 'focus' => 'Advanced problem solving', 'topics' => ['Graphs and traversal', 'Dynamic programming', 'Greedy algorithms', 'Heaps and shortest paths']],
        ],
        'projects' => ['Sorting algorithm visualizer', 'Maze solver and path finder', 'Search and sort benchmark tool', 'Prefix-based autocomplete demo'],
    ],
    [
        'slug' => 'sql-dbms',
        'name' => 'SQL & Database Systems',
        'icon' => '🗃️',
        'description' => 'Query relational data and learn how databases keep information organized and reliable.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Relational data and queries', 'topics' => ['Tables, rows, and keys', 'SELECT and filtering', 'Sorting and limiting results', 'INSERT, UPDATE, and DELETE']],
            ['name' => 'Intermediate', 'focus' => 'Combining and shaping data', 'topics' => ['JOIN types', 'Grouping and aggregate functions', 'Subqueries and views', 'Indexes and query plans']],
            ['name' => 'Advanced', 'focus' => 'Reliable database design', 'topics' => ['Normalization and schema design', 'Transactions and ACID', 'Constraints and integrity', 'Query optimization and security']],
        ],
        'projects' => ['Student course registration database', 'Library inventory and lending database', 'Store sales analysis with SQL', 'Inventory and reorder tracking system'],
    ],
    [
        'slug' => 'html-css',
        'name' => 'HTML & CSS',
        'icon' => '🎨',
        'description' => 'Create accessible, responsive pages and polished interfaces for the web.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Page foundations', 'topics' => ['HTML document structure', 'Text, links, and images', 'Forms and semantic elements', 'CSS selectors, colors, and spacing']],
            ['name' => 'Intermediate', 'focus' => 'Responsive layouts', 'topics' => ['Box model and positioning', 'Flexbox and CSS Grid', 'Responsive design and media queries', 'Accessibility and forms']],
            ['name' => 'Advanced', 'focus' => 'Scalable interface design', 'topics' => ['Design tokens and reusable styles', 'Transitions and animations', 'Complex responsive layouts', 'Browser tools and performance']],
        ],
        'projects' => ['Personal portfolio site', 'Responsive cafe landing page', 'Accessible product catalog', 'Student dashboard interface'],
    ],
    [
        'slug' => 'computer-networks',
        'name' => 'Computer Networks',
        'icon' => '🌐',
        'description' => 'Explore how devices communicate, route traffic, and protect information.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'Network foundations', 'topics' => ['Network types and topologies', 'OSI and TCP/IP models', 'MAC and IP addresses', 'DNS and the web request journey']],
            ['name' => 'Intermediate', 'focus' => 'Addressing and transport', 'topics' => ['IPv4 subnetting', 'TCP and UDP', 'Routing and switching basics', 'HTTP, HTTPS, and common ports']],
            ['name' => 'Advanced', 'focus' => 'Security and troubleshooting', 'topics' => ['TLS and secure communication', 'Firewalls and network security', 'Congestion and reliability', 'Packet analysis and troubleshooting']],
        ],
        'projects' => ['Network topology visualizer', 'DNS lookup command-line tool', 'Subnet planning worksheet app', 'Local network troubleshooting guide'],
    ],
    [
        'slug' => 'ai-ml',
        'name' => 'Artificial Intelligence & Machine Learning',
        'icon' => '🤖',
        'description' => 'Learn how data, models, and careful evaluation combine to solve useful problems.',
        'levels' => [
            ['name' => 'Beginner', 'focus' => 'AI and data basics', 'topics' => ['AI, machine learning, and deep learning', 'Data types and features', 'Training and test data', 'Simple rules and classification']],
            ['name' => 'Intermediate', 'focus' => 'Training and evaluating models', 'topics' => ['Supervised and unsupervised learning', 'Regression and classification', 'Model evaluation and overfitting', 'Feature preparation and pipelines']],
            ['name' => 'Advanced', 'focus' => 'Neural networks and responsible AI', 'topics' => ['Neural network building blocks', 'Embeddings and deep learning concepts', 'Bias, privacy, and responsible use', 'Deployment and model monitoring']],
        ],
        'projects' => ['Spam message classifier', 'Movie recommendation prototype', 'Review sentiment analyzer', 'Image classifier with a small public dataset'],
    ],
];