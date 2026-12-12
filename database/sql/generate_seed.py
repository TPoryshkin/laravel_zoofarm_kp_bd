import random, datetime as dt
random.seed(102)
D=dt.date
TODAY=D(2026,12,12)
START=D(2026,9,1)
out=[]
def q(v):
    if v is None: return 'NULL'
    if isinstance(v,(int,float)): return str(v)
    if isinstance(v,(dt.date,dt.datetime)): return "'"+str(v)+"'"
    return "'"+str(v).replace("'","''")+"'"
def ins(t,cols,rows,chunk=500):
    for i in range(0,len(rows),chunk):
        out.append(f"INSERT INTO {t} ({','.join(cols)}) VALUES\n"+",\n".join('('+','.join(q(x) for x in r)+')' for r in rows[i:i+chunk])+';')

# ---- taxon hierarchy
tax=[ # id,parent,name,latin,rank,desc
(1,None,'Ссавці','Mammalia','клас','Хребетні тварини, що вигодовують дитинчат молоком'),
(2,1,'Хижі','Carnivora','ряд','Хутрові хижаки: потребують м\'ясо-рибних кормів'),
(3,1,'Гризуни','Rodentia','ряд','Рослиноїдні гризуни'),
(4,1,'Зайцеподібні','Lagomorpha','ряд','Кролики та зайці'),
(5,2,'Куницеві','Mustelidae','родина',None),
(6,2,'Псові','Canidae','родина',None),
(7,3,'Шиншилові','Chinchillidae','родина',None),
(8,3,'Нутрієві','Myocastoridae','родина',None),
(9,4,'Зайцеві','Leporidae','родина',None),
(10,5,'Норка (рід)','Neovison','рід',None),
(11,5,'Куниця (рід)','Martes','рід',None),
(12,6,'Лисиця (рід)','Vulpes','рід',None),
(13,7,'Шиншила (рід)','Chinchilla','рід',None),
(14,8,'Нутрія (рід)','Myocastor','рід',None),
(15,9,'Кролик (рід)','Oryctolagus','рід',None),
(16,10,'Норка американська','Neovison vison','вид','Основний вид господарства, клітинне утримання у шедах'),
(17,11,'Соболь','Martes zibellina','вид','Цінне хутро, потребує спокою'),
(18,12,'Лисиця звичайна','Vulpes vulpes','вид','Сріблясто-чорна та руда форми'),
(19,12,'Песець','Vulpes lagopus','вид','Полярна лисиця, блакитний та білий песець'),
(20,13,'Шиншила довгохвоста','Chinchilla lanigera','вид','Потребує купання в піску'),
(21,14,'Нутрія','Myocastor coypus','вид','Напівводне утримання'),
(22,15,'Кролик свійський','Oryctolagus cuniculus','вид','Хутрові породи: рекс, шиншила радянська'),
]
ins('taxon',['id','parent_id','name','latin_name','taxon_rank','description'],tax)
parent={t[0]:t[1] for t in tax}

rooms=[(1,'Шед №1','шед',420.0,120,'Норки, двоярусні клітки'),(2,'Шед №2','шед',260.0,60,'Соболі'),
(3,'Вольєрний блок №3','вольєр',600.0,40,'Лисиці та песці'),(4,'Клітковий блок №4','клітковий блок',150.0,70,'Шиншили, опалюване приміщення'),
(5,'Вольєр №5','вольєр',300.0,40,'Нутрії, з басейнами'),(6,'Клітковий блок №6','клітковий блок',220.0,70,'Кролики'),
(7,'Карантинне приміщення','карантин',80.0,20,'Нові надходження'),(8,'Ізолятор','ізолятор',40.0,10,'Хворі тварини')]
ins('room',['id','name','room_type','area','capacity','description'],rooms)

feeds=[(1,"Яловичі субпродукти","м'ясний",'кг',38.00,300),(2,'Курячі субпродукти',"м'ясний",'кг',30.00,250),
(3,'Рибний фарш (мойва)','рибний','кг',42.00,200),(4,'Вівсяна каша (суха суміш)','зерновий','кг',14.00,100),
(5,'Комбікорм для хутрових звірів','комбікорм','кг',22.00,150),(6,'Гранульований корм для шиншил','комбікорм','кг',85.00,20),
(7,'Сіно лучне','грубий','кг',5.50,100),(8,'Морква кормова','овочевий','кг',9.00,80),(9,'Ячмінь','зерновий','кг',8.50,100),
(10,'Сухе молоко','молочний','кг',120.00,10),(11,'Вітамінно-мінеральний премікс','вітамінний','кг',210.00,5),
(12,"Риб'ячий жир",'вітамінний','л',160.00,5),(13,'Буряк кормовий','овочевий','кг',6.00,80)]
MINS={1: 40, 2: 20, 3: 30, 4: 15, 5: 15, 6: 3, 7: 15, 8: 15, 9: 10, 10: 1, 11: 0.5, 12: 1, 13: 10}
ins('feed',['id','name','feed_type','unit','price','min_stock'],[(a,b,c,d,e,MINS[a]) for a,b,c,d,e,f in feeds])
price={f[0]:f[4] for f in feeds}

fn=[ # taxon, feed, daily
(5,1,0.120),(5,3,0.080),(5,4,0.030),(5,11,0.002),(5,12,0.003),
(17,1,0.150),(17,9,0.020),
(6,1,0.250),(6,2,0.100),(6,3,0.120),(6,4,0.080),(6,11,0.004),
(19,3,0.180),
(3,7,0.050),
(20,6,0.035),(20,7,0.030),
(8,9,0.150),(8,8,0.200),(8,13,0.150),
(9,5,0.120),(9,7,0.100),(9,8,0.080),
(16,10,0.005)]
ins('feed_norm',['taxon_id','feed_id','daily_qty'],fn)

wt=[(1,'Чистка кліток','Прибирання кліток та піддонів',3),(2,'Заміна підстилки','Заміна соломи/тирси в будиночках',5),
(3,'Ветеринарний огляд','Плановий огляд ветеринарним лікарем',10),(4,'Вакцинація','Щеплення від чуми м\'ясоїдних / ВГХК',5),
(5,'Зважування','Контроль маси тіла',2),(6,'Обробка від паразитів','Дегельмінтизація та обробка шкіри',4),
(7,'Купання в піску','Надання ванночки з вулканічним піском',1),(8,'Стрижка кігтів','Підрізання кігтів',3),
(9,'Бонітування','Оцінка якості хутра та племінної цінності',8)]
ins('work_type',['id','name','description','duration_min'],wt)
wdur={w[0]:w[3] for w in wt}
wn=[(1,3,30),(1,5,14),(1,6,60),(2,1,2),(2,4,180),(2,9,180),(3,2,7),(3,8,30),(20,7,2),(4,2,7),(4,4,180),(22,1,3),(8,1,4)]
ins('work_norm',['taxon_id','work_type_id','period_days'],wn)

emp=[(1,'Іваненко Олена Петрівна','Головний зоотехнік','+380501112233',D(2019,3,1)),(2,'Коваль Максим Сергійович','Ветеринарний лікар','+380672223344',D(2020,5,12)),
(3,'Шевчук Наталія Володимирівна','Звіровод','+380633334455',D(2021,2,1)),(4,'Бондар Ігор Іванович','Звіровод','+380954445566',D(2022,8,15)),
(5,'Ткаченко Людмила Миколаївна','Комірник','+380665556677',D(2018,11,20)),(6,'Мельник Віктор Олегович','Директор','+380506667788',D(2017,1,10))]
ins('employee',['id','full_name','position','phone','hire_date'],emp)
sup=[(1,'ТОВ «Агрокорм-Харків»','+380577001122','м. Харків, вул. Полтавський шлях, 150'),(2,'ФОП Литвиненко С. А. (м\'ясна сировина)','+380679001122','м. Чугуїв, вул. Харківська, 12'),
(3,'ТОВ «Рибпром Південь»','+380482334455','м. Одеса, Митна площа, 1'),(4,'ПП «Зерно Слобожанщини»','+380574556677','м. Мерефа, вул. Дніпровська, 40'),
(5,'ТОВ «ВетФарм-Україна»','+380442223344','м. Київ, просп. Перемоги, 67')]
ins('supplier',['id','name','phone','address'],sup)
fsup={1:2,2:2,3:3,4:4,5:1,6:1,7:4,8:4,9:4,10:1,11:5,12:5,13:4}
ins('users',['name','email','password','role','created_at','updated_at'],[
('Адміністратор','admin@zoofarm.ua','$2y$10$UZSZGEMC0iN58G/AEQrU5eECtoe4YR8O7.KG1eIpf7VquW8Ff4IuK','admin',dt.datetime(2026,9,1,9),dt.datetime(2026,9,1,9)),
('Іваненко О. П.','zootech@zoofarm.ua','$2y$10$dAuKVGfeUsWolgz7S9pjKOcJbRG.G05qixX34pXK6Fek/Xx.2topO','zootechnician',dt.datetime(2026,9,1,9),dt.datetime(2026,9,1,9)),
('Гість','guest@zoofarm.ua','$2y$10$R/jueFVeywpTHyiLanVxHOJ0Yum7PuyY.0yVNqpy1C57rIR5PcwmO','viewer',dt.datetime(2026,9,1,9),dt.datetime(2026,9,1,9))])

# effective norms (nearest ancestor wins)
def chain(t):
    c=[]
    while t: c.append(t); t=parent[t]
    return c
def eff(t, norms):
    res={}
    for depth,a in enumerate(chain(t)):
        for (tt,k,v) in norms:
            if tt==a and k not in res: res[k]=v
    return res

names={'f':['Аврора','Бета','Віра','Габі','Дана','Ева','Жасмин','Зоря','Ірма','Калина','Ліра','Мія','Ніка','Оля','Пава','Роса','Сніжка','Тая','Уля','Фіона','Хлоя','Чара','Юна','Ява','Злата','Белла','Луна','Мальва','Вишня','Ласка'],
 'm':['Арчі','Бакс','Вольт','Граф','Дукат','Еней','Жорж','Зевс','Ірбіс','Кай','Лорд','Марс','Нептун','Оскар','Принц','Рекс','Сокіл','Тайсон','Умка','Фокс','Хан','Цезар','Шах','Ярик','Бурштин','Вітер','Гром','Дим','Мартін','Сапфір']}
colors={16:['стандартна темно-коричнева','пастель','сапфір','біла','чорна (блек)'],17:['темний (головка)','бурий','світлий'],18:['руда','сріблясто-чорна','платинова'],
19:['блакитний','білий','тіньовий'],20:['стандарт сірий','біле ебоні','бежева','чорний вельвет'],21:['стандартна','золотиста','біла'],22:['рекс кастор','шиншила радянська','білий велетень']}
plan=[(16,1,95),(17,2,40),(18,3,18),(19,3,14),(20,4,50),(21,5,28),(22,6,52)]
animals=[]; aid=0
for tid,rid,n in plan:
    for i in range(n):
        aid+=1
        sex=random.choice(['самець','самиця'])
        nm=random.choice(names['m' if sex=='самець' else 'f'])+f'-{aid:03d}'
        age=random.randint(120,1500)
        bd=TODAY-dt.timedelta(days=age)
        ad=bd+dt.timedelta(days=random.randint(0,min(90,age-30)))
        w={16:(1.2,2.5),17:(1.0,1.8),18:(5,8),19:(6,9),20:(0.45,0.8),21:(5,9),22:(3,5.5)}[tid]
        animals.append([aid,nm,tid,rid,None,sex,bd,ad,round(random.uniform(*w),2),random.choice(colors[tid]),'утримується',None])
# mothers
for a in animals:
    if random.random()<0.25:
        moms=[b for b in animals if b[2]==a[2] and b[5]=='самиця' and b[6] < a[6]-dt.timedelta(days=300)]
        if moms: a[4]=random.choice(moms)[0]
# some in quarantine / isolator / sold / dead
for a in random.sample(animals,6): a[3]=7; a[11]='Нове надходження, карантин 30 днів'
for a in random.sample([x for x in animals if x[3]!=7],4): a[3]=8; a[11]='Лікування'
for a in random.sample([x for x in animals if x[3] not in (7,8)],14): a[10]='продано'
for a in random.sample([x for x in animals if x[10]=='утримується' and x[3] not in (7,8)],4): a[10]='вибула'
ins('animal',['id','name','taxon_id','room_id','sex','birth_date','arrival_date','weight','color','status','notes'],[a[:4]+a[5:] for a in animals])
for a in animals:
    if a[4]: out.append(f"UPDATE animal SET mother_id={a[4]} WHERE id={a[0]};")
active=[a for a in animals if a[10]=='утримується']

# feedings & receipts simulation
stock={f:0.0 for f in price}
receipts=[]; feedings=[]
day=START
need_room={}
for a in active:
    for f,v in eff(a[2],fn).items():
        need_room[(a[3],f)]=need_room.get((a[3],f),0)+v
daily={}
for (r,f),v in need_room.items(): daily[f]=daily.get(f,0)+v
while day < TODAY:
    # weekly purchases on Mondays
    if day.weekday()==0:
        for f,v in daily.items():
            if stock[f] < v*9 or day==START:
                qty=round(v*random.uniform(7,9)+ (v*5 if day==START else 0),0) or 1
                pr=round(price[f]*random.uniform(0.95,1.05),2)
                receipts.append((f,fsup[f],day,qty,pr)); stock[f]+=qty
    for (r,f),v in sorted(need_room.items()):
        qty=round(v*random.uniform(0.95,1.05),2)
        if qty<=0: qty=0.01
        if stock[f]>=qty:
            emp_id=random.choice([3,4]) if r!=4 else 3
            feedings.append((r,f,emp_id,dt.datetime.combine(day,dt.time(random.choice([7,8,16]),random.randint(0,59))),qty)); stock[f]-=qty
    day+=dt.timedelta(days=1)
# interleave by date so triggers keep stock>=0
events=[('r',dt.datetime.combine(x[2],dt.time(6,0)),x) for x in receipts]+[('f',x[3],x) for x in feedings]
events.sort(key=lambda e:e[1])
rbuf=[];fbuf=[]
def flush():
    if rbuf: ins('feed_receipt',['feed_id','supplier_id','receipt_date','qty','price'],rbuf[:]); rbuf.clear()
    if fbuf: ins('feeding',['room_id','feed_id','employee_id','fed_at','qty'],fbuf[:]); fbuf.clear()
last=None
for k,_,x in events:
    if k!=last: flush(); last=k
    (rbuf if k=='r' else fbuf).append(x)
flush()
# work log
wl=[]
for a in active:
    for w,p in eff(a[2],[(t,k,v) for t,k,v in wn]).items():
        d=max(START-dt.timedelta(days=p),a[7])+dt.timedelta(days=random.randint(0,p-1))
        while d < TODAY:
            if random.random()<0.97:
                emp_id=2 if w in (3,4,6) else (1 if w==9 else random.choice([3,4]))
                wl.append((a[0],w,emp_id,dt.datetime.combine(d,dt.time(random.randint(9,16),random.choice([0,15,30,45]))),None))
            d+=dt.timedelta(days=p+random.choice([0,0,0,1,-1 if p>3 else 0]))
wl.sort(key=lambda x:x[3])
ins('work_log',['animal_id','work_type_id','employee_id','performed_at','notes'],wl)
open('/home/user/sql/02_seed.sql','w').write('USE zoofarm;\nSET NAMES utf8mb4;\n'+'\n'.join(out)+'\n')
print(len(animals),len(receipts),len(feedings),len(wl))
