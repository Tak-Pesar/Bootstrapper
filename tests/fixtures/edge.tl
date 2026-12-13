// LAYER 7

int ? = Int;
long ? = Long;
double ? = Double;
string ? = String;
vector {t:Type} # [ t ] = Vector t;
int128 4*[ int ] = Int128;
int256 8*[ int ] = Int256;
int512 16*[ int ] = Int512;

---types---

boolFalse#bc799737 = Bool;
boolTrue#997275b5 = Bool;
true#3fedd339 = True;
vector#1cb5c415 {t:Type} # [ t ] = Vector t;

/* a block
   comment */
point#0000002a x:int y:int = Point;
pointNamed x:int y:int name:string = Point;
size#2b w:double h:double = Size;

shape.none#100 = shape.Shape;
shape.circle#101 center:Point radius:double = shape.Shape;
shape.polygon#102 points:Vector<Point> holes:Vector<Vector<Point>> = shape.Shape;
shape.path#103 points:vector<point> sizes:vector<%Size> closed:Bool = shape.Shape;
shape.group#104 flags:# hidden:flags.0?true locked:flags.0?true label:flags.1?string
	children:flags.2?Vector<Shape>
	origin:flags.3?point
	scale:flags.3?double = shape.Shape;

numbers#201 a:int b:long c:double d:int128 e:int256 f:int512 g:bytes h:string i:Bool = Numbers;
lists#202 ints:Vector<int> longs:Vector<long> doubles:Vector<double> strings:Vector<string> bools:Vector<Bool> bigs:Vector<int128> nested:Vector<Vector<long>> = Lists;
options#203 flags:# flags2:# a:flags.0?int b:flags2.0?long c:flags.31?string d:flags2.31?true e:flags.5?Vector<int> f:flags2.5?Bool g:flags.6?Numbers = Options;
p_q_inner_data#204 pq:string = P_Q_inner_data;
wrapper#205 inner:Object any:Lists = Wrapper;

===1===
versioned#301 a:int = Versioned;
===2===
versioned#302 a:int b:string = Versioned;

---functions---

shape.draw#401 flags:# shape:Shape fast:flags.0?true = Bool;
shape.list#402 limit:int = Vector<Shape>;
shape.count#403 = Vector<int>;
invokeWithShape#404 {X:Type} shape:shape.Shape query:!X = X;
echo#405 point:Point = Point;
