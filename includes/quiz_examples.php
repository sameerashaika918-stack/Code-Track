<?php

// Each row: concept, working example, expected result, faulty example, correct fix, explanation.
return [
'c-programming' => [
1 => [
['Data types','int n=2; printf("%d",n+2);','4','int n=2; printf("%d",n+2)','Add a semicolon after the printf call.','An int stores a whole number and %d prints it.'],
['Input and output','int n=5; printf("%d",n);','5','int n; scanf("%d",n);','Pass the address with scanf("%d", &n).','scanf needs the variable address so it can store the input.'],
['Operators','printf("%d",7/2);','3','printf("%f",7/2);','Use %d for the integer result.','Integer division of 7 by 2 discards the remainder.'],
['Conditions','if(4%2==0) printf("even");','even','if(4%2=0) printf("even");','Use == to compare instead of =.','A condition compares the remainder with zero.'],
['Program structure','int main(void){printf("C"); return 0;}','C','main(void){printf("C"); return 0;}','Declare the return type as int.','A C program starts in a function with a declared return type.'],
],
2 => [
['Loops','int s=0; for(int i=1;i<=3;i++) s+=i; printf("%d",s);','6','for(int i=1;i<3;i++) s+=i;','Include 3 by changing the test to i<=3.','The loop adds 1, 2, and 3.'],
['Functions','int twice(int n){return n*2;} printf("%d",twice(4));','8','int twice(int n){return n+2;}','Return n*2 from the function.','The function doubles its argument.'],
['Arrays','int a[]={2,4,6}; printf("%d",a[1]);','4','int a[]={2,4,6}; printf("%d",a[3]);','Use a valid index such as a[1].','C arrays start at index zero and this array has three items.'],
['Strings','char s[]="code"; printf("%c",s[0]);','c','char s[]="code"; printf("%c",s[5]);','Use a valid character index from 0 through 3.','The string has four visible characters; index 5 is outside the array.'],
['Pointers','int n=7; int *p=&n; printf("%d",*p);','7','int n=7; int *p=n;','Initialize p with the address &n.','A pointer stores an address and *p reads the value there.'],
],
3 => [
['Structures','struct P{int x;}; struct P p={4}; printf("%d",p.x);','4','struct P p={4}; printf("%d",p->x);','Use dot notation for a structure value.','The arrow operator is for a pointer to a structure.'],
['Dynamic memory','int *p=malloc(sizeof *p); *p=5; printf("%d",*p); free(p);','5','int *p=malloc(sizeof *p); *p=5; free(*p);','Pass the allocated pointer to free(p), not the integer *p.','free must receive the address returned by malloc.'],
['Linked lists','int a[]={2,8}; int *p=a; printf("%d",*(p+1));','8','int a[]={2,8}; int *p=a; printf("%d",*p+1);','Dereference the next element with *(p+1).','Pointer arithmetic moves to the next array element.'],
['Unions','union V{int n;}; union V v={9}; printf("%d",v.n);','9','union V v={9}; printf("%d",v->n);','Use dot notation for a union value.','A union value uses the same member access as a structure value.'],
['Safe formatting','int n=12; printf("%d",n);','12','int n=12; printf("%s",n);','Use %d for an integer.','The format specifier must match the argument type.'],
],
],
'python' => [
1 => [
['Variables and types','n=2; print(n+2)','4','n=2; print(n +)','Complete the expression with a value after the plus sign.','The variable stores an integer and the expression adds two.'],
['Input and output','n=int("5"); print(n+1)','6','n="5"; print(n+1)','Convert the text to an integer before adding.','Input text must be converted before numeric addition.'],
['Operators','print(10//2)','5','print(10//0)','Use a nonzero divisor.','Dividing by zero raises an error.'],
['Conditions','n=4; print("even" if n%2==0 else "odd")','even','if n%2=0: print("even")','Use == to compare the remainder with zero.','A condition uses equality comparison, not assignment.'],
['Conditions and simple collections','values=[1,2,3,4]; print(4 in values)','True','values=[1,2,3,4]; print(4 not in values)','Use in, not not in, to check whether 4 is present.','The not in operator reverses a membership check.'],
],
2 => [
['Functions',"def twice(n):\n    return n*2\nprint(twice(4))",'8',"def twice(n):\n    return n+2\nprint(twice(4))",'Return n*2 to double the input.','A function returns the value produced by its body.'],
['Comprehensions','print([x*x for x in [1,2,3]])','[1, 4, 9]','print([x*x for x in [1,2,3] if x>3])','Remove the filter or use a condition that keeps the intended values.','The comprehension squares each value in the list.'],
['Dictionaries','d={"a":3}; print(d["a"])','3','d={"a":3}; print(d["b"])','Read the key that exists, "a".','A dictionary lookup uses its key.'],
['Exceptions','print(int("4"))','4','print(int("four"))','Convert a numeric string such as "4".','int can convert text that represents a whole number; invalid text raises ValueError.'],
['Classes',"class Box:\n    pass\nb=Box()\nprint(isinstance(b,Box))",'True',"class Box:\n    pass\nb=Box\nprint(isinstance(b,Box))",'Create an instance with Box().','The class call creates an object of that class.'],
],
3 => [
['Generators','g=(x*x for x in [1,2,3]); print(next(g))','1','g=(x*x for x in [1,2,3]); print(g[0])','Use next(g) to get the next generated value.','A generator yields values one at a time and is not indexed.'],
['Decorators',"def tag(f):\n    return lambda: \"ok\"\nprint(tag(None)())",'ok',"def tag(f):\n    return lambda: \"ok\"\nprint(tag(None))",'Call the returned function with ().','The decorator result is a function that must be called.'],
['Context managers',"import io\nfrom contextlib import closing\nwith closing(io.StringIO('ok')) as f:\n    print(f.closed)",'False',"import io\nfrom contextlib import closing\nwith closing(io.StringIO('ok')) as f:\n    print(f.clsoed)",'Use the correct attribute name closed.','The context manager closes the file-like object after the block.'],
['Sorting keys','items=["aa","b"]; print(sorted(items,key=len)[0])','b','items=["aa","b"]; print(sorted(items)[0])','Sort with key=len to order by length.','A key function controls the value used for ordering.'],
['Testing',"def add(a,b):\n    return a+b\nprint(add(2,3)==5)",'True',"def add(a,b):\n    return a-b\nprint(add(2,3)==5)",'Return a+b from the add function.','A small assertion checks the expected result.'],
],
],
'java' => [
1 => [
['Variables and types','int n=2; System.out.print(n+2);','4','int n=2; System.out.print(n+2)','End the statement with a semicolon.','An int stores a whole number.'],
['Operators','System.out.print(7/2);','3','System.out.print(7%2);','Use / for the quotient.','The percent operator returns the remainder.'],
['Conditions','int n=4; System.out.print(n%2==0);','true','int n=4; System.out.print(n%2=0);','Use == for comparison.','The equality expression returns a boolean.'],
['Arrays','int[] a={2,4,6}; System.out.print(a[2]);','6','int[] a={2,4,6}; System.out.print(a[3]);','Use an index from 0 through 2.','Java arrays are zero-indexed.'],
['Methods','static int twice(int n){return n*2;} System.out.print(twice(4));','8','static int twice(int n){return n+2;}','Return n*2 from the method.','A method can return the result of its calculation.'],
],
2 => [
['Constructors','class Box{int n; Box(int x){n=x;}} Box b=new Box(3); System.out.print(b.n);','3','class Box{int n; Box(int x){n=x;}} Box b=new Box();','Pass an int to match the constructor.','The constructor requires one integer argument.'],
['Inheritance','class A{int n=2;} class B extends A{} B b=new B(); System.out.print(b.n);','2','class B extends A{} A a=new B(); System.out.print(a.missing);','Read the inherited field n.','A subclass inherits accessible members from its parent.'],
['Exceptions','try{throw new RuntimeException();}catch(RuntimeException e){System.out.print("caught");}','caught','try{throw new RuntimeException();}catch(IllegalArgumentException e){System.out.print("caught");}','Catch RuntimeException or one of its parents.','The catch type must match the thrown exception.'],
['Collections','java.util.List<Integer> a=java.util.Arrays.asList(2,4); System.out.print(a.get(1));','4','java.util.List<Integer> a=java.util.Arrays.asList(2,4); System.out.print(a.get(2));','Use get(1) for the second item.','A list with two items has indexes zero and one.'],
['Interfaces','interface Named{String name();} class Student implements Named{public String name(){return "Mia";}} System.out.print(new Student().name());','Mia','class Student implements Named{String name(){return "Mia";}}','Declare the implemented interface method public.','Interface methods are public and implementing methods must keep that visibility.'],
],
3 => [
['Streams','System.out.print(java.util.stream.Stream.of(1,2,3).mapToInt(x->x).sum());','6','java.util.stream.Stream.of(1,2,3).mapToInt(x->x).sum();','Print the stream sum to see the result.','mapToInt converts each item and sum totals them.'],
['Lambdas','java.util.function.IntUnaryOperator f=x->x*2; System.out.print(f.applyAsInt(4));','8','java.util.function.IntUnaryOperator f=x->x+2; System.out.print(f.applyAsInt(4));','Multiply x by 2 in the lambda.','The lambda supplies the operator body.'],
['Generics','java.util.List<String> a=new java.util.ArrayList<>(); a.add("ok"); System.out.print(a.get(0));','ok','java.util.List<String> a=new java.util.ArrayList<>(); a.add(2);','Add a String to a List<String>.','Generics restrict the values a collection accepts.'],
['Enums','enum Level{LOW,HIGH} Level x=Level.HIGH; System.out.print(x.ordinal());','1','enum Level{LOW,HIGH} Level x=Level.MEDIUM;','Use an enum constant that is declared.','Enum values are limited to the listed constants.'],
['Immutability','final int n=3; System.out.print(n);','3','final int n=3; n=4;','Do not assign a new value to a final variable.','A final variable can be assigned only once.'],
],
],
'dsa' => [
1 => [
['Array indexing','a=[2,4,6]; print(a[1])','4','a=[2,4,6]; print(a[3])','Use index 0, 1, or 2.','The second item is at index one.'],
['Searching','a=[1,3,5]; print(3 in a)','True','a=[1,3,5]; print(3 not in a)','Use in instead of not in for a presence check.','The not in operator reverses the membership result.'],
['Sorting','print(sorted([3,1,2]))','[1, 2, 3]','print(sorted([3,1,2],reverse=descending))','Remove reverse=descending for ascending order.','The default sorted order is ascending; descending is not defined here.'],
['Linked lists','nodes=["A","B"]; print(nodes[1])','B','nodes=["A","B"]; print(nodes[2])','Access the second node with index 1.','This two-item sequence has valid indexes zero and one.'],
['Complexity',"count=0\nfor x in [1,2,3]:\n    count += 1\nprint(count)",'3',"count=0\nfor x in [1,2,3]:\n    count += 1\nprint(y)",'Print count, the variable updated by the loop.','One loop visits n items once, so its work grows linearly.'],
],
2 => [
['Stacks','s=[1,2]; s.append(9); print(s.pop())','9','s=[1,2]; print(s[0])','Use pop() to remove the top stack item.','A stack removes the most recently added item.'],
['Queues','from collections import deque; q=deque([7,2]); q.append(3); print(q.popleft())','7','from collections import deque; q=deque([1,2]); print(q.pop())','Use popleft() to remove the oldest item.','A queue processes items in first-in, first-out order.'],
['Recursion',"def f(n):\n    return 1 if n==0 else n*f(n-1)\nprint(f(3))",'6',"def f(n):\n    return n*f(n-1)\nprint(f(3))",'Add a base case for n==0.','The base case stops recursive calls.'],
['Hash maps','d={"a":2}; d["b"]=3; print(d["b"])','3','d={"a":2}; print(d["b"])','Add the key before reading it.','A hash map lookup needs a stored key.'],
['Trees','tree={"v":2,"left":1,"right":3}; print(tree["v"])','2','tree={"v":2,"left":1}; print(tree["right"])','Create the right child before accessing it.','A child reference must exist before it is read.'],
],
3 => [
['Graph traversal','g={"A":["B"],"B":[]}; print(g["A"][0])','B','g={"A":["B"],"B":[]}; print(g["C"])','Start from a vertex present in the graph.','Adjacency lists are keyed by existing vertices.'],
['Dynamic programming','dp=[0,1,1,2]; print(dp[3])','2','dp=[0,1,1,2]; print(dp[4])','Use an index within the computed table.','The table has entries indexed zero through three.'],
['Greedy choices','coins=[10,5,1]; print(coins[0])','10','coins=[10,5,1]; print(coins[3])','Select an item that exists in the candidate list.','A greedy step chooses from the available candidates.'],
['Heaps','import heapq; h=[1,3,2]; heapq.heapify(h); print(heapq.heappop(h))','1','import heapq; h=[3,2,1]; print(heapq.heappop(h))','Call heapify before popping from a plain list.','heapify establishes the heap ordering.'],
['Shortest paths','dist={"A":0,"B":4}; print(dist["B"])','4','dist={"A":0,"B":4}; print(dist["C"])','Add the destination to the distance map first.','A distance lookup needs a discovered vertex.'],
],
],
'sql-dbms' => [
1 => [
['SELECT and filtering','SELECT name FROM students WHERE score >= 80;','Ava','SELECT name students WHERE score >= 80;','Add FROM before the table name.','SELECT lists columns and FROM names the table.'],
['Sorting','SELECT name FROM students ORDER BY score DESC;','Highest score first','SELECT name FROM students ORDER score DESC;','Add BY after ORDER.','ORDER BY sorts rows by the chosen column.'],
['Counting','SELECT COUNT(*) FROM students;','3','SELECT COUNT name FROM students;','Use COUNT(*) to count rows.','COUNT(*) counts all rows in the result.'],
['Inserting','INSERT INTO students(name) VALUES ("Ava");','One row added','INSERT students(name) VALUES ("Ava");','Add INTO after INSERT.','INSERT INTO names the destination table.'],
['Updating','UPDATE students SET score=90 WHERE id=1;','Row 1 updated','UPDATE students score=90 WHERE id=1;','Add SET before the assignment.','UPDATE uses SET to specify changed values.'],
],
2 => [
['JOINs','SELECT s.name,c.title FROM students s JOIN courses c ON s.course_id=c.id;','Matching student and course','SELECT s.name,c.title FROM students s JOIN courses c;','Add an ON condition to match related rows.','The join condition connects rows through their keys.'],
['Grouping','SELECT course_id,COUNT(*) FROM students GROUP BY course_id;','Count per course','SELECT course_id,COUNT(*) FROM students;','Group by course_id when selecting it with COUNT.','GROUP BY makes one aggregate result per course.'],
['Aggregates','SELECT AVG(score) FROM students;','Average score','SELECT score,AVG(score) FROM students;','Group by score or select only the aggregate.','An aggregate returns one value unless grouped.'],
['Subqueries','SELECT name FROM students WHERE score>(SELECT AVG(score) FROM students);','Above-average students','SELECT name FROM students WHERE score>AVG(score);','Place AVG in a subquery or use HAVING.','The subquery calculates the comparison value.'],
['Indexes','CREATE INDEX idx_score ON students(score);','Index created','CREATE INDEX idx_score students(score);','Add ON before the table name.','CREATE INDEX uses ON to name its table.'],
],
3 => [
['Transactions','START TRANSACTION; UPDATE accounts SET balance=balance-5 WHERE id=1; COMMIT;','Change committed','START TRANSACTION; UPDATE accounts SET balance=balance-5 WHERE id=1;','Commit or roll back the transaction.','COMMIT makes the transaction changes permanent.'],
['Normalization','CREATE TABLE enrollments(student_id INT, course_id INT, PRIMARY KEY(student_id,course_id));','One student-course pair','CREATE TABLE enrollments(student_id INT, course_id INT, PRIMARY KEY(student_id));','Use both columns in the composite key.','A student can enroll in more than one course.'],
['Constraints','CREATE TABLE users(email VARCHAR(100) UNIQUE);','Unique email values','CREATE TABLE users(email VARCHAR(100) UNIQUE NOT NULL);','Keep UNIQUE and add NOT NULL when email is required.','The constraints reject duplicates and missing email values.'],
['CTEs','WITH top_scores AS (SELECT score FROM students) SELECT * FROM top_scores;','Scores listed','WITH top_scores AS (SELECT score students) SELECT * FROM top_scores;','Add FROM before students.','A CTE still uses normal SELECT and FROM syntax.'],
['Query planning','EXPLAIN SELECT * FROM students WHERE id=1;','Plan displayed','EXPLAIN SELECT * students WHERE id=1;','Use FROM before the table name.','EXPLAIN inspects a valid query plan.'],
],
],
'html-css' => [
1 => [
['HTML structure','<h1>Welcome</h1>','Large heading: Welcome','<h1>Welcome<h1>','Close the element with </h1>.','An opening and closing tag form the heading.'],
['Links','<a href="home.html">Home</a>','A Home link','<a home.html>Home</a>','Add href="home.html" to the opening tag.','The href attribute supplies the link destination.'],
['Images','<img src="logo.png" alt="Logo">','Logo image with text alternative','<img src="logo.png">','Add useful alt text.','Alt text describes the image to readers and assistive tools.'],
['Forms','<label for="email">Email</label><input id="email">','Label connected to the field','<label>Email</label><input id="mail">','Match the label for value to the input id.','Matching identifiers connect the label and input.'],
['CSS selectors','p { color: blue; }','Paragraph text is blue','p { color blue; }','Add a colon after the color property.','CSS declarations use property: value syntax.'],
],
2 => [
['Flexbox','display:flex; justify-content:center;','Items centered on the main axis','display:flex; justify-content:middle;','Use center as the justify-content value.','Flexbox uses center to align items on an axis.'],
['Grid','display:grid; grid-template-columns:1fr 1fr;','Two equal columns','display:grid; grid-template-column:1fr 1fr;','Use the plural property grid-template-columns.','The plural property defines the grid columns.'],
['Responsive design','@media(max-width:600px){body{font-size:14px;}}','Smaller text at narrow widths','@media(max-width:600px) body{font-size:14px;}','Wrap the media rule body in braces.','A media rule needs braces around its declarations.'],
['Box model','box-sizing:border-box; width:200px;','Width includes padding and border','box-sizing:border; width:200px;','Use border-box as the value.','border-box includes padding and border in the width.'],
['Accessible controls','<button type="button">Save</button>','A keyboard-operable button','<div onclick="save()">Save</div>','Use a button element for an action.','Native buttons include keyboard and accessibility behavior.'],
],
3 => [
['Design tokens',':root { --brand:#3454d1; } color:var(--brand);','Brand color reused','color:var(--missing);','Define the custom property before using it.','A CSS variable must be declared in scope.'],
['Animations','transition:transform .2s ease;','Transform changes smoothly','transition transform .2s ease;','Add a colon after transition.','CSS declarations require a colon between property and value.'],
['Responsive layout','img { max-width:100%; height:auto; }','Image fits its container','img { max-width:100 height:auto; }','Add a unitless percentage terminator: 100%.','A valid percentage value includes the percent sign.'],
['Specificity','button.primary { color:blue; }','Matching primary button is blue','button.primary color:blue;','Add braces around the rule declaration.','A CSS rule needs braces around its declarations.'],
['Performance','img { width:100%; height:auto; }','Image keeps its ratio','img { width:100%; height:0; }','Use height:auto to preserve the image ratio.','Automatic height keeps the original aspect ratio.'],
],
],
'computer-networks' => [
1 => [
['IP addresses','Host 192.168.1.4/24; gateway 192.168.1.1; target 192.168.1.9','Target is on the local network','Host 192.168.1.4/24; gateway 192.168.1.1; target 192.168.2.9','Use the router gateway to reach a different subnet.','A /24 network shares the first three IPv4 octets.'],
['DNS','Name lookup: codetrack.local -> 192.168.1.8','192.168.1.8','Name lookup: codetrack.local -> no record','Add a DNS record for the requested name.','DNS maps a name to a network address.'],
['OSI layers','TCP segment -> IP packet -> Ethernet frame','Frame carries a packet that carries a segment','Ethernet frame -> TCP segment -> IP packet','Encapsulate TCP inside IP, then inside the link frame.','Each lower layer wraps the data from the layer above.'],
['HTTP','Client sends GET /index.php; server returns 200','Successful response','Client sends GET /index.php; server returns 404','Request an existing path or create the missing resource.','A 404 response means the requested resource was not found.'],
['Network devices','Switch forwards a frame using a MAC address','Frame goes to the matching local port','Switch forwards using a domain name','Use a MAC address for local frame forwarding.','A switch learns which MAC addresses are on its ports.'],
],
2 => [
['Subnetting','Address 192.168.1.20/24; network 192.168.1.0/24','Host is inside the network','Address 192.168.1.20/24; network 192.168.2.0/24','Use the matching 192.168.1.0/24 network.','The first three octets match the /24 network.'],
['TCP','TCP sends data with acknowledgements and ordering','Reliable ordered stream','TCP sends each datagram without ordering','Use UDP for datagrams without a connection.','TCP provides a reliable ordered byte stream.'],
['UDP','DNS query uses UDP port 53','DNS query sent to port 53','DNS query uses TCP port 25','Use the DNS service port 53.','Port 53 is assigned to DNS.'],
['Routing','Route 10.0.0.0/8 via 192.168.1.1','Traffic uses gateway 192.168.1.1','Route 10.0.0.0/8 via missing gateway','Use a reachable next-hop gateway.','A route needs a valid next hop or interface.'],
['Ports','HTTPS service listens on TCP 443','Client connects to port 443','HTTPS service listens on TCP 21','Configure the HTTPS service on port 443.','TCP port 443 is the standard HTTPS port.'],
],
3 => [
['TLS','Browser checks a certificate for example.test','Secure connection if certificate matches','Browser accepts a certificate for other.test','Use a valid certificate for the requested host.','TLS verifies the server identity as well as encrypting traffic.'],
['Firewalls','Rule allows inbound TCP 443','HTTPS traffic is allowed','Rule blocks inbound TCP 443','Allow the required service port in the firewall.','A firewall rule controls traffic by direction and port.'],
['Troubleshooting','Ping gateway succeeds; DNS lookup fails','Check DNS configuration','Ping gateway fails; DNS lookup succeeds','Check local link and gateway routing first.','A failed gateway ping points to local connectivity.'],
['Packet analysis','SYN, SYN-ACK, ACK','TCP connection established','SYN, RST, no ACK','Check why the destination rejected the connection.','The three-way handshake ends with ACK.'],
['Congestion','Many retransmissions and rising delay','Network path is congested or lossy','No packets sent but delay rises','Check packet loss and link utilization.','Retransmissions and delay can indicate congestion or loss.'],
],
],
'ai-ml' => [
1 => [
['Features','features=[2,4]; print(len(features))','2','features=[2,4]; print(features[2])','Use an index that exists, such as 1.','The list has two input features at indexes zero and one.'],
['Labels','label="spam"; print(label.upper())','SPAM','label="spam"; print(label.upper','Close the method call with a parenthesis.','A label is the target category in supervised learning.'],
['Training data','train=[1,2,3]; print(len(train))','3','train=[1,2,3]; print(train[3])','Use an index from zero through two.','Training examples are the data used to fit a model.'],
['Classification','scores=[0.2,0.8]; print(scores.index(max(scores)) )','1','scores=[0.2,0.8]; print(scores.index(min(scores)))','Choose the index of the largest class score.','Classification selects the predicted class.'],
['Evaluation','correct=8; total=10; print(correct/total)','0.8','correct=8; total=0; print(correct/total)','Use a nonzero number of evaluated examples.','Accuracy is correct predictions divided by all predictions.'],
],
2 => [
['Regression','prediction=3.0; actual=2.0; print(abs(actual-prediction))','1.0','prediction=3.0; actual=2.0; print(actual-prediction)','Use abs(actual-prediction) to get a nonnegative error.','Absolute error measures distance without a negative sign.'],
['Classification metrics','tp=8; fp=2; print(tp/(tp+fp))','0.8','tp=8; fp=2; print(tp/fp)','Use tp/(tp+fp) for precision.','Precision is true positives divided by predicted positives.'],
['Overfitting','train_score=1.0; test_score=0.6; print(train_score>test_score)','True','train_score=1.0; test_score=0.6; print(train_score<test_score)','Use > to compare the training score with the test score.','A higher training score than test score can signal overfitting.'],
['Data preparation','x=[2,4]; scaled=[v/2 for v in x]; print(scaled[1])','2.0','x=[2,4]; scaled=[v/2 for v in x]; print(scaled[2])','Use index 0 or 1 for this two-item list.','Scaling transforms feature values to a chosen range.'],
['Pipelines','steps=["scale","model"]; print(len(steps))','2','steps=["scale","model"]; print(steps[2])','Read a valid step at index 0 or 1.','A pipeline applies preprocessing and a model in sequence.'],
],
3 => [
['Neural networks','inputs=3; weights=3; print(inputs*weights)','9','inputs=3; weights=3; print(inputs+weights)','Multiply each input by its corresponding weight.','A weighted input contributes to a neuron activation.'],
['Embeddings','vector=[0.1,0.2,0.3]; print(len(vector))','3','vector=[0.1,0.2,0.3]; print(vector[3])','Use an index from zero through two.','An embedding represents an item as a vector of numbers.'],
['Responsible AI','consent=True; print(consent)','True','consent=False; print(consent)','Collect data only with appropriate consent.','Responsible systems consider privacy and permission.'],
['Deployment','version="1.0"; print(version)','1.0','version="1.0"; print(versoin)','Use the variable name version consistently.','A deployment records which model version is serving.'],
['Monitoring','errors=2; requests=100; print(errors/requests)','0.02','errors=2; requests=0; print(errors/requests)','Measure the error rate over a nonzero request count.','Monitoring tracks how a deployed model performs over time.'],
],
],
];
