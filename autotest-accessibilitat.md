# Checklist d'Autotest d'Accessibilitat Web

## 1. Protocol i Metodologia d'Execució de l'Autotest

Per dur a terme l'autotest d'accessibilitat i usabilitat de manera rigorosa, l'alumnat ha de seguir una seqüència de treball estructurada en tres etapes consecutives:

1. **Etapa d'Avaluació Automàtica Inicial**:
   * Executar eines d'anàlisi estàtica i dinàmica sobre l'aplicació web local (com les extensions WAVE, axe DevTools o Google Lighthouse).
   * Consultar la guia oficial de referència *How to Meet WCAG 2.2 (Quick Reference)* del W3C per aïllar els criteris de conformitat aplicables als nivells A i AA en les tecnologies HTML, CSS i JavaScript.

2. **Etapa d'Inspecció Manual i Verificació Heurística**:
   * Realitzar una navegació manual exhaustiva utilitzant exclusivament el teclat (tecla `Tab`, `Shift+Tab`, `Enter` i `Espai`).
   * Desactivar els fulls d'estil CSS per validar l'ordre del flux documental de l'HTML.
   * Verificar les combinacions de color i el contrast mitjançant eines de simulació de daltonisme (Adobe Color, COOLORS o connectors del navegador).

3. **Etapa de Documentació i Registre de Correccions (Backlog)**:
   * Registrar cada inconformitat detectada a la taula del backlog al final d'aquest document.
   * Refactoritzar el codi font HTML/CSS/JS per resoldre els bloquejos detectats.

---

## 2. Bloc 1: Estructura i Semàntica HTML (Principis Robust i Perceptible)

L'ús d'un HTML semàntic adequat permet que els agents d'usuari i les tecnologies d'assistència (com els lectors de pantalla) interpretin fidelment l'estructura i el significat del document. La WCAG estableix que l'estructura i les relacions del contingut hand de poder ser determinades per programari.

Abans d'emplenar la taula de verificació, reviseu que el document utilitzi l'estructura jeràrquica correcta. Si s'utilitzen múltiples seccions de navegació, és obligatori diferenciar-les mitjançant atributs `aria-label`.

| Estat de Verificació | Criteri i Element d'Avaluació | Mètode de Comprovació i Eines | Observacions i Acció Correctora |
| :--- | :--- | :--- | :--- |
| **OK** | **Punts de referència semàntics (Landmarks)**<br>Ús d'elements `<header>`, `<nav>`, `<main>`, `<aside>` i `<footer>`. | Inspecció del codi font HTML. Verificar que `<main>` sigui únic i contingui el contingut principal. | Si hi ha més d'un `<nav>`, afegir `aria-label="Navegació principal"` i `aria-label="Peu de pàgina"`. |
| **OK** | **Jerarquia d'encapçalaments (`<h1>` a `<h6>`)**<br>Estructura de titulars coherent sense salts de nivell. | Anàlisi d'estructura d'encapçalaments amb WAVE o l'extensió HeadingsMap. | Assegurar un únic `<h1>` per pàgina i que cap `<h3>` aparegui immediatament després d'un `<h1>`. |
| **OK** | **Distinció semàntica entre botons i enllaços**<br>Utilització de `<button>` per accions i `<a>` per navegació. | Cerca al codi de `<div onclick="">` o `<a href="#">`. | Substituir els elements no semàntics per `<button>`. Si s'utilitzen contenidors personalitzats, incorporar `role="button"`. |
| **OK** | **Atributs ARIA i estats d'interfície bàsics**<br>Presència de `aria-expanded` en elements desplegables. | Revisió del DOM interactiu al navegador. | Comprovar que elements com menús hamburguesa actualitzin dinàmicament `aria-expanded="true"` o `"false"`. |

---

## 3. Bloc 2: Percepció Visual, Color i Adaptabilitat (Principi Perceptible)

Les discapacitats visuals engloben des de la visió reduïda fins a la ceguesa total i el daltonisme (que afecta aproximadament un 8% dels homes a nivell mundial). La informació visual ha de ser distingible i adaptable a les necessitats de configuració de l'usuari.

Quan dissenyeu o avalueu la interfície visual, cal assegurar-se que el text i les imatges tinguin una alternativa accessible i que el contrast de color compleixi amb els requeriments mínims.

| Estat de Verificació | Criteri i Element d'Avaluació | Mètode de Comprovació i Eines | Observacions i Acció Correctora |
| :--- | :--- | :--- | :--- |
| **OK** | **Alternatives de text en imatges (`alt`)**<br>Descripció textual de contingut no textual. | Comprovar que les imatges informatives tinguin atribut `alt` descriptiu i les decoratives `alt=""`. | Eliminar la inclusió d'imatges informatives exclusivament mitjançant la propietat CSS `background-image`. |
| **OK** | **Ràtio de contrast de color (Nivell AA)**<br>Contrast mínim de 4.5:1 per a text normal i 3:1 per a text gran. | Anàlisi de combinacions de color amb Adobe Color, COOLORS o Color Contrast Analyzer. | Modificar les tonalitats de primer pla o fons en aquelles combinacions classificades com a *Poor* o no conformes. |
| **OK** | **Independència del color**<br>No transmetre informació o estat només mitjançant el color. | Simular visió monocromàtica o daltonisme (protanopia, deuteranopia). | Afegir icones, text explicatiu o patrons visuals a més dels canvis de color en missatges d'èxit o error. |
| **OK** | **Redimensionament de text i Zoom**<br>Ús d'unitats relatives (`rem`, `em`) en lloc d'absolutes (`px`). | Ampliar el zoom del navegador fins al 200%. | Verificar que el text no s'encavalcui ni s'hagi de fer *scroll* horitzontal no desitjat. |

---

## 4. Bloc 3: Navegabilitat, Teclat i Control de Focus (Principi Utilitzable)

Tots els components interactius d'una interfície han de ser operables per usuaris amb discapacitat motriu o que utilitzen dispositius alternatius (com trackballs, punters de cap o navegació per teclat estàndard).

Un dels errors més greus d'accessibilitat és eliminar l'indicador de focus visual per raons estètiques sense proporcionar un ormeig alternatiu.

| Estat de Verificació | Criteri i Element d'Avaluació | Mètode de Comprovació i Eines | Observacions i Acció Correctora |
| :--- | :--- | :--- | :--- |
| **OK** | **Accés complet per teclat**<br>Tots els elements interactius reben el focus amb la tecla `Tab`. | Navegar per tota la pàgina fent servir només el teclat sense utilitzar el ratolí. | Assegurar-se que no hi ha trampes de focus (*keyboard traps*) on l'usuari quedi bloquejat dins un component. |
| **OK** | **Focus visual clar i perceptible**<br>L'element actiu ressalta clarament a la pantalla. | Inspeccionar l'estat `:focus` en CSS. | Prohibit l'ús de `outline: none` o `outline: 0` sense substituir-ho per un estil de focus clar (`outline: 2px solid...`). |
| **OK** | **Enllaç de drecera d'avançada (*Skip to main content*)**<br>Permet saltar els blocs repetitius de navegació. | Prem la tecla `Tab` al carregar la pàgina. | Verificar que aparegui un enllaç visible al rebre el focus que apunti directament a l'element `<main id="main">`. |
| **OK** | **Ordre lògic de navegació**<br>El recorregut del focus segueix l'ordre visual i de lectura. | Revisar l'ordre de tabulació al llarg del document. | Eliminar valors positius de `tabindex` (`tabindex="1"`), utilitzant només `tabindex="0"` o `tabindex="-1"`. |

---

## 5. Bloc 4: Formularis, Estats de la Interfície i Gestió d'Errors (Principi Entenedor i UX Modern)

La gestió de formularis i la comunicació de l'estat del sistema són punts crítics on la usabilitat i l'accessibilitat s'intersequen. Un producte digital accessible ha de dissenyar de forma conscient tots els estats de la interfície (inicial, buit, càrrega i error) per generar confiança en l'usuari.

Els formularis han de reduir la càrrega cognitiva dividint-se en seccions lògiques i proporcionant feedback immediat i comprensible.

| Estat de Verificació | Criteri i Element d'Avaluació | Mètode de Comprovació i Eines | Observacions i Acció Correctora |
| :--- | :--- | :--- | :--- |
| **OK** | **Associació explícita d'etiquetes (`<label>`)**<br>Vincular cada camp d'entrada amb la seva etiqueta. | Revisar que l'atribut `for` del `<label>` coincideixi exactament amb l'`id` del camp `<input>`. | No confiar en l'atribut `placeholder` com a única etiqueta del camp. |
| **OK** | **Gestió d'errors útil i accessible**<br>Informar d'on és l'error, en què consisteix i com resoldre'l. | Intentar enviar el formulari amb dades incorrectes o buides. | Evitar canviar només el color del fons o la vora a roig. Afegir text d'ajuda i regions dinàmiques `aria-live="assertive"`. |
| **OK** | **Feedback de càrrega i estat del sistema**<br>Elecció de *spinner*, *skeleton* o barra de progrés segons el context. | Simular latència de xarxa en les peticions asíncrones (DevTools). | Utilitzar *skeletons* de càrrega per a continguts estructurats i *spinners* o barres per a accions puntuals, evitant pantalles en blanc. |
| **OK** | **Estructuració i Autocompletat**<br>Agrupació de camps i facilitat d'emplenament. | Revisar l'ús de `<fieldset>`, `<legend>` i l'atribut `autocomplete`. | Incorporar `autocomplete` en camps estàndard (correu, nom, adreça) per permetre l'emplenament automàtic del navegador. |

---

## 6. Backlog de Correccions Tècniques i Millores d'Accessibilitat

Tot seguit s'inclou la plantilla on l'estudiant ha de registrar de forma sistemàtica les deficiències trobades durant el procés d'autotest, indicant la seva gravetat i la solució tècnica aplicada en el codi font.

| ID Incidència | Criteri WCAG / Bloc | Descripció de la Barrera Detectada | Nivell de Gravetat (Bloquejant / Alta / Mitjana) | Solució Tècnica Aplicada en Codi | Estat Final |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **INC-01** | Bloc 3 - Focus | Falta d'indicador de focus visible en navegar mitjançant teclat. | Alta | S'ha afegit un indicador visual amb `:focus-visible`, utilitzant un contorn de 3 px i separació respecte a l'element. | **Corregit** |
| **INC-02** | Bloc 3 - Navegació | Absència d'enllaç per saltar al contingut principal en algunes pàgines. | Mitjana | S'ha incorporat l'enllaç «Saltar al contingut principal» a les pàgines amb navegació repetitiva (`index.php` i `alimento.php`). | **Corregit** |
| **INC-03** | Bloc 1 - Semàntica HTML | Navegació principal sense un nom accessible que permeti identificar-la. | Mitjana | S'ha afegit l'atribut `aria-label="Navegación principal"` a l'element de navegació principal. | **Corregit** |
| **INC-04** | Bloc 2 - Percepció visual | Imatges decoratives sense una alternativa de text adequada. | Baixa | S'ha establert `alt=""` a les imatges decoratives perquè els lectors de pantalla les puguin ignorar. | **Corregit** |
| **INC-05** | Bloc 4 - Formularis | Missatges d'error sense una notificació accessible per a les tecnologies d'assistència. | Alta | S'ha incorporat `role="alert"` als missatges d'error perquè els lectors de pantalla els anunciïn. | **Corregit** |
| **INC-06** | Bloc 1 - Semàntica HTML | Encabezats de la taula nutricional sense l'atribut `scope`. | Mitjana | S'ha afegit `scope="col"` als encapçalaments de les columnes de la taula nutricional. | **Corregit** |

---

## 7. Referències Tècniques i Recursos de Consulta

Per ampliar informació o resoldre dubtes específics de codificació durant el procés de millora, es recomana consultar les següents fonts de referència:

* **W3C Web Accessibility Initiative (WAI)**: Guia de referència ràpida *How to Meet WCAG 2.2*.
* **Traducció oficial de la normativa WCAG**: Directrius i criteris de conformitat en català del Consorci W3C.
* **WebAIM (Web Accessibility in Mind)**: Eines d'avaluació de contrast i navegació per teclat.