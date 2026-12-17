- EduMarket
EduMarket është një platformë online që synon të mundësojë shitjen, blerjen dhe shkëmbimin falas të materialeve mësimore ndërmjet studentëve. Qëllimi i platformës është të krijojë një hapësirë ku studentët mund të publikojnë, kërkojnë dhe gjejnë materiale mësimore në mënyrë të thjeshtë dhe të shpejtë, duke promovuar bashkëpunimin dhe ndarjen e njohurive.

- Platforma do të përfshijë funksionalitete si publikimi i materialeve, kërkimi dhe filtrimi, menaxhimi i porosive, shkëmbimi i materialeve, komunikimi ndërmjet përdoruesve dhe administrimi i platformës.

- Teknologjitë
HTML5 – Strukturimi i faqeve të platformës.
CSS3 – Dizajnimi dhe përshtatja e ndërfaqes për pajisje të ndryshme.
JavaScript – Ndërveprimi dhe funksionalitetet dinamike të platformës.
PHP – Zhvillimi i logjikës së aplikacionit dhe komunikimi me databazën.
MySQL – Ruajtja dhe menaxhimi i të dhënave.
Git & GitHub – Menaxhimi i versioneve dhe bashkëpunimi ndërmjet anëtarëve të grupit.

- Struktura e zhvillimit
Projekti do të zhvillohet gradualisht, duke filluar me ndërfaqen Frontend dhe më pas duke vazhduar me Backend-in dhe integrimin me databazën.

- Qëllimi
Të krijohet një platformë e thjeshtë, funksionale dhe e lehtë për t'u përdorur, e cila ndihmon studentët të kenë qasje më të lehtë në materiale mësimore dhe të bashkëpunojnë me njëri-tjetrin.

- Përshkrimi i folderave
BackEnd/ Përmban pjesën e sistemit që funksionon prapa platformës dhe merret me përpunimin e kërkesave, zbatimin e logjikës dhe ruajtjen e të dhënave.
    • application/ – Përmban shërbimet që kryejnë veprimet kryesore të sistemit, si menaxhimi i shpalljeve, porosive, mesazheve dhe shkëmbimeve.
    • domain/ – Përmban klasat që përfaqësojnë elementet kryesore të EduMarket, si përdoruesit, materialet, porositë dhe mesazhet.
    • infrastructure/ – Përmban pjesën që mundëson komunikimin me databazën, modelet për ruajtjen dhe marrjen e të dhënave, konfigurimet dhe migrimet e databazës.
    • presentation/ – Përmban kontrolluesit që pranojnë kërkesat nga platforma dhe Routes që përcaktojnë se cilat funksione ekzekutohen për secilën kërkesë.
FrontEnd/ Përmban pjesën vizuale të platformës, pra faqet dhe elementet me të cilat ndërveprojnë përdoruesit.
    • js/ – Përmban kodin JavaScript që mundëson funksione dhe ndërveprime në faqe, si kërkimi, publikimi i materialeve dhe menaxhimi i porosive.
    • pages/ – Përmban faqet kryesore të platformës, si ballina, kyçja, regjistrimi, profili, materialet, mesazhet dhe paneli i përdoruesit.
    • photo/ – Përmban fotografitë që përdoren në platformë.
    • styles/ – Përmban skedarët CSS që përcaktojnë dizajnin, ngjyrat dhe pamjen e faqeve.

- Anëtari: Moduli - Paketat / klasat që i takojnë
    • Arsa Asllani: M1 – Shpalljet	Routes: listingRoutes, categoryRoutes
                                    Controllers: ListingController, CategoryController
                                    Services: ListingService, ListingFactory, CategoryService
                                    Entity: Listing, SaleListing, FreeListing, ExchangeListing, Material, Category
                                    Models: ListingModel, MaterialModel, CategoryModel
    
    • Art Hasi	M2 – Porosia - Routes: orderRoutes
                               Controllers: OrderController
                               Services: OrderService
                               Entity: Order, OrderItem
                               Models: OrderModel
    
    • Berti Morina	M3 – Komunikimi	Routes: messageRoutes
                                    Controllers: MessageController
                                    Services: MessageService
                                    Entity: Message
                                    Models: MessageModel

Të gjithë anëtarët	Punë e përbashkët – Shkëmbimet (nuk është modul individual)	
    Berti: exchangeRoutes, ExchangeRequestController
    Art: ExchangeRequestService, ExchangeRequestModel
    Arsa: ExchangeRequest
Të gjithë anëtarët	Punë e përbashkët – Autentifikimi, konfigurimi dhe skeleti

Antarët e grupit: Art Hasi, Arsa Asllani, Berti Morina.