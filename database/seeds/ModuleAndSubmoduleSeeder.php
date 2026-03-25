<?php

use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\Submodule;
use App\Models\TypeOfComponent;

class ModuleAndSubmoduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $component1 = TypeOfComponent::create([
            'name' => "Technical"
        ]);

        $component2 = TypeOfComponent::create([
            'name' => "Functional"
        ]);

        // SAP Modules -----------------------------------------------------------------

        $module1 = Module::create([
            'code' => "FI",
            'name' => "Contabilidad Financiera",
            'icon' => "fa-calculator",
            'id_type_of_component' => $component2->id
        ]);
        
        $module2 = Module::create([
            'code' => "IM",
            'name' => "Inversiones",
            'icon' => "fa-money",
            'id_type_of_component' => $component2->id
        ]);

        $module3 = Module::create([
            'code' => "TR",
            'name' => "Tesoreria",
            'icon' => "fa-pie-chart",
            'id_type_of_component' => $component2->id
        ]);

        $module4 = Module::create([
            'code' => "CO",
            'name' => "Controlling",
            'icon' => "fa-signal",
            'id_type_of_component' => $component2->id
        ]);

        $module5 = Module::create([
            'code' => "LO",
            'name' => "Gestión Datos Generales De Loística",
            'icon' => "fa-object-group",
            'id_type_of_component' => $component2->id
        ]);

        $module6 = Module::create([
            'code' => "EC",
            'name' => "Enterprise Controlling",
            'icon' => "fa-building",
            'id_type_of_component' => $component2->id
        ]);

        $module7 = Module::create([
            'code' => "SD",
            'name' => "Ventas Y Distribución",
            'icon' => "fa-bar-chart",
            'id_type_of_component' => $component2->id
        ]);

        $module8 = Module::create([
            'code' => "PS",
            'name' => "Gestión De Proyectos",
            'icon' => "fa-book",
            'id_type_of_component' => $component2->id
        ]);

        $module9 = Module::create([
            'code' => "MM",
            'name' => "Gestión De Materiales",
            'icon' => "fa-tasks",
            'id_type_of_component' => $component2->id
        ]);

        $module10 = Module::create([
            'code' => "QM",
            'name' => "Calidad",
            'icon' => "fa-thumbs-o-up",
            'id_type_of_component' => $component2->id
        ]);

        $module11 = Module::create([
            'code' => "PP",
            'name' => "Producción",
            'icon' => "fa-th-list",
            'id_type_of_component' => $component2->id
        ]);

        $module12 = Module::create([
            'code' => "HR",
            'name' => "Gestión Del Personal",
            'icon' => "fa-users",
            'id_type_of_component' => $component2->id
        ]);

        $module13 = Module::create([
            'code' => "IS-R",
            'name' => "Industry Solution Retail",
            'icon' => "fa-industry",
            'id_type_of_component' => $component2->id
        ]);

        $module14 = Module::create([
            'code' => "PM",
            'name' => "Gestión Del Mantenimiento",
            'icon' => "fa-pencil-square-o",
            'id_type_of_component' => $component2->id
        ]);

        $module15 = Module::create([
            'code' => "ABAP",
            'name' => "Advanced Business Application Programming",
            'icon' => "fa-code",
            'id_type_of_component' => $component1->id
        ]);

        $module16 = Module::create([
            'code' => " ",
            'name' => "Basis",
            'icon' => "fa-server",
            'id_type_of_component' => $component1->id
        ]);

        $module17 = Module::create([
            'code' => "BI",
            'name' => "Business Intelligence",
            'icon' => "fa-briefcase",
            'id_type_of_component' => $component1->id
        ]);

        $module18 = Module::create([
            'code' => "CA",
            'name' => "Cross-Application Components",
            'icon' => "fa-crosshairs",
            'id_type_of_component' => $component1->id
        ]);

        $module19 = Module::create([
            'code' => "NW",
            'name' => "NetWeaver",
            'icon' => "fa-window-restore",
            'id_type_of_component' => $component1->id
        ]);

        // SAP Submodules -----------------------------------------------------------------

        Submodule::create([
            'code' => "FI-GL",
            'name' => "Cuentas de Mayor",
            'id_module' => $module1->id,
        ]);

        Submodule::create([
            'code' => "FI-LC",
            'name' => "Consolidación Sociedades",
            'id_module' => $module1->id,
        ]);

        Submodule::create([
            'code' => "FI-AR",
            'name' => "Cuentas a Cobrar",
            'id_module' => $module1->id,
        ]);

        Submodule::create([
            'code' => "FI-AP",
            'name' => "Cuentas a Pagar",
            'id_module' => $module1->id,
        ]);

        Submodule::create([
            'code' => "FI-AA",
            'name' => "Gestión de Activos",
            'id_module' => $module1->id,
        ]);

        Submodule::create([
            'code' => "FI-SL",
            'name' => "Special Ledger Cierres",
            'id_module' => $module1->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Gestión de Inversiones",
            'id_module' => $module2->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Programa Conciliación",
            'id_module' => $module3->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Provisiones Posicionamientos",
            'id_module' => $module3->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Control de Fondos",
            'id_module' => $module3->id,
        ]);

        Submodule::create([
            'code' => "CO-CCA",
            'name' => "Contabilidad por Centros Coste",
            'id_module' => $module4->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Contabilidad Presupuestaria",
            'id_module' => $module4->id,
        ]);

        Submodule::create([
            'code' => "CO-PC",
            'name' => "Control de Costes del Producto",
            'id_module' => $module4->id,
        ]);

        Submodule::create([
            'code' => "CO-PA",
            'name' => "Analisis de Rentabilidad",
            'id_module' => $module4->id,
        ]);

        Submodule::create([
            'code' => "CO-OPA",
            'name' => "Ordenes Internas",
            'id_module' => $module4->id,
        ]);

        Submodule::create([
            'code' => "CO-ABC",
            'name' => "Costes Basados en Actividades",
            'id_module' => $module4->id,
        ]);

        Submodule::create([
            'code' => "LO-MD",
            'name' => "Datos Básicos",
            'id_module' => $module5->id,
        ]);

        Submodule::create([
            'code' => "LO-VC",
            'name' => "Gestión Variantes de Productos",
            'id_module' => $module5->id,
        ]);

        Submodule::create([
            'code' => "LO-PR",
            'name' => "Modelos Previsión y Comportamientos",
            'id_module' => $module5->id,
        ]);

        Submodule::create([
            'code' => "LO-ECH",
            'name' => "Cambios Ingenieria Objetos SAP",
            'id_module' => $module5->id,
        ]);

        /*Submodule::create([
            'code' => " ",
            'name' => " ",
            'id_module' => $module6->id,
        ]);*/

        Submodule::create([
            'code' => "EC-PCA",
            'name' => "Contabilidad Centros Beneficio",
            'id_module' => $module6->id,
        ]);

        Submodule::create([
            'code' => "EC-BP",
            'name' => "Planificación del Negocio",
            'id_module' => $module6->id,
        ]);

        Submodule::create([
            'code' => "EC-MC",
            'name' => "Consolidación a Nivel Directivo",
            'id_module' => $module6->id,
        ]);

        Submodule::create([
            'code' => "EC-EIS",
            'name' => "Executive Information System",
            'id_module' => $module6->id,
        ]);

        Submodule::create([
            'code' => "SD-MD",
            'name' => "Datos maestros",
            'id_module' => $module7->id,
        ]);

        Submodule::create([
            'code' => "SD-SLS",
            'name' => "Gestión de Ventas",
            'id_module' => $module7->id,
        ]);

        Submodule::create([
            'code' => "SD-GF",
            'name' => "GestiónTarifas y Condiciones de Precio",
            'id_module' => $module7->id,
        ]);

        Submodule::create([
            'code' => "SD-SHP",
            'name' => "Gestión de Expediciones",
            'id_module' => $module7->id,
        ]);

        Submodule::create([
            'code' => "SD-BIL",
            'name' => "Facturación",
            'id_module' => $module7->id,
        ]);

        Submodule::create([
            'code' => "SD-IS",
            'name' => "Sistemas de Información",
            'id_module' => $module7->id,
        ]);

        Submodule::create([
            'code' => "SD-EDI",
            'name' => "Intercambio Electrónico de Datos",
            'id_module' => $module7->id,
        ]);

        Submodule::create([
            'code' => "PS-BD",
            'name' => "Datos Basicos",
            'id_module' => $module8->id,
        ]);

        Submodule::create([
            'code' => "PS-OS",
            'name' => "Planificación del proyecto",
            'id_module' => $module8->id,
        ]);

        Submodule::create([
            'code' => "PS-PLN",
            'name' => "Plan de Costes",
            'id_module' => $module8->id,
        ]);

        Submodule::create([
            'code' => "PS-APM",
            'name' => "Proceso de Aprobación",
            'id_module' => $module8->id,
        ]);

        Submodule::create([
            'code' => "PS-EXE",
            'name' => "Seguimiento y Progreso del Proyecto",
            'id_module' => $module8->id,
        ]);

        Submodule::create([
            'code' => "PS-IS",
            'name' => "Sistema de Información",
            'id_module' => $module8->id,
        ]);

        Submodule::create([
            'code' => "MM-MRP",
            'name' => "Planificación Necesidades Materiales",
            'id_module' => $module9->id,
        ]);

        Submodule::create([
            'code' => "MM-PUR",
            'name' => "Gestión de Compras",
            'id_module' => $module9->id,
        ]);

        Submodule::create([
            'code' => "MM-IM",
            'name' => "Gestión de Inventarios",
            'id_module' => $module9->id,
        ]);

        Submodule::create([
            'code' => "MM-WM",
            'name' => "Gestión de Almacenes",
            'id_module' => $module9->id,
        ]);

        Submodule::create([
            'code' => "MM-VI",
            'name' => "Verificación de Facturas",
            'id_module' => $module9->id,
        ]);

        Submodule::create([
            'code' => "MM-EDI",
            'name' => "Intercambio Electrónico de Datos",
            'id_module' => $module9->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Sistema Clasificación",
            'id_module' => $module9->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Gestión de Lotes",
            'id_module' => $module9->id,
        ]);

        Submodule::create([
            'code' => "QM-PT",
            'name' => "Herramientas de planificación",
            'id_module' => $module10->id,
        ]);

        Submodule::create([
            'code' => "QM-IM",
            'name' => "Proceso de Inspección",
            'id_module' => $module10->id,
        ]);

        Submodule::create([
            'code' => "QM-QC",
            'name' => "Control de Calidad",
            'id_module' => $module10->id,
        ]);

        Submodule::create([
            'code' => "QM-CA",
            'name' => "Certificados de Calidad",
            'id_module' => $module10->id,
        ]);

        Submodule::create([
            'code' => "QM-QN",
            'name' => "Notificaciones de Calidad",
            'id_module' => $module10->id,
        ]);

        Submodule::create([
            'code' => "PP-BD",
            'name' => "Datos Basicos",
            'id_module' => $module11->id,
        ]);

        Submodule::create([
            'code' => "PP-SOP",
            'name' => "Gestión de la Demanda",
            'id_module' => $module11->id,
        ]);

        Submodule::create([
            'code' => "PP-MP",
            'name' => "Plan Maestro",
            'id_module' => $module11->id,
        ]);

        Submodule::create([
            'code' => "PP-CRP",
            'name' => "Plan de Capacidades",
            'id_module' => $module11->id,
        ]);

        Submodule::create([
            'code' => "PP-MRP",
            'name' => "Plan de Materiales",
            'id_module' => $module11->id,
        ]);

        Submodule::create([
            'code' => "PP-SFC",
            'name' => "Ordenes de Fabricación",
            'id_module' => $module11->id,
        ]);

        Submodule::create([
            'code' => "PP-PC",
            'name' => "Costes de producto",
            'id_module' => $module11->id,
        ]);

        Submodule::create([
            'code' => "PP-IS",
            'name' => "Sistema de Información",
            'id_module' => $module11->id,
        ]);

        Submodule::create([
            'code' => "PP-PI",
            'name' => "Industria de procesos",
            'id_module' => $module11->id,
        ]);

        Submodule::create([
            'code' => "PP-CFG",
            'name' => "Configuración de Producto",
            'id_module' => $module11->id,
        ]);

        Submodule::create([
            'code' => "HR-PA-EMP",
            'name' => "Datos Maestros de Personal",
            'id_module' => $module12->id,
        ]);

        Submodule::create([
            'code' => "HR-PA-PAY",
            'name' => "Nómina",
            'id_module' => $module12->id,
        ]);

        Submodule::create([
            'code' => "HR-PA-TRV",
            'name' => "Gastos de Viaje",
            'id_module' => $module12->id,
        ]);

        Submodule::create([
            'code' => "HR-PD-OM",
            'name' => "Organización y Planificación",
            'id_module' => $module12->id,
        ]);

        Submodule::create([
            'code' => "HR-PD-PD",
            'name' => "Desarrollo de Personal",
            'id_module' => $module12->id,
        ]);

        Submodule::create([
            'code' => "HR-PD-SCM",
            'name' => "Gestión de la Formación",
            'id_module' => $module12->id,
        ]);

        Submodule::create([
            'code' => "HR-PA-APP",
            'name' => "Selección de Personal",
            'id_module' => $module12->id,
        ]);

        Submodule::create([
            'code' => "HR-PA-TIM",
            'name' => "Gestión de Tiempos",
            'id_module' => $module12->id,
        ]);

        Submodule::create([
            'code' => "IS-R",
            'name' => "Planificación de Surtidos",
            'id_module' => $module13->id,
        ]);

        Submodule::create([
            'code' => "IS-R",
            'name' => "Reaprovisionamiento",
            'id_module' => $module13->id,
        ]);

        Submodule::create([
            'code' => "IS-R",
            'name' => "Formatos de presentación",
            'id_module' => $module13->id,
        ]);

        Submodule::create([
            'code' => "IS-R",
            'name' => "Sales Retail",
            'id_module' => $module13->id,
        ]);

        Submodule::create([
            'code' => "CP",
            'name' => "Inventario de proveedores",
            'id_module' => $module13->id,
        ]);

        Submodule::create([
            'code' => "MM",
            'name' => "Compras Retail",
            'id_module' => $module13->id,
        ]);

        Submodule::create([
            'code' => "SD",
            'name' => "Transporte",
            'id_module' => $module13->id,
        ]);

        Submodule::create([
            'code' => "RIS",
            'name' => "Sistema de Información Retail",
            'id_module' => $module13->id,
        ]);

        Submodule::create([
            'code' => "RIS",
            'name' => "Sistema de Información Retail",
            'id_module' => $module13->id,
        ]);

        Submodule::create([
            'code' => "PM-EQM",
            'name' => "Identificación Descripción",
            'id_module' => $module14->id,
        ]);

        Submodule::create([
            'code' => "PM-PRM",
            'name' => "Mantenimiento Preventivo",
            'id_module' => $module14->id,
        ]);

        Submodule::create([
            'code' => "PM-WOC",
            'name' => "Ordenes de Mantenimiento",
            'id_module' => $module14->id,
        ]);

        Submodule::create([
            'code' => "PM-PRO",
            'name' => "Proyectos de Mantenimiento",
            'id_module' => $module14->id,
        ]);

        Submodule::create([
            'code' => "PM-SM",
            'name' => "Gestión del Servicio",
            'id_module' => $module14->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "ABAP 00",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "ABAP Workbench",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "ALE",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "ALV reporting",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "ASAP methodology",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Business Connector",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Business Server Pages",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Business Workflow",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Data Dictionary",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Dialog Programming",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "EBP",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "EDI",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "IDOCS",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Internet Application Server",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "LSMW",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Menu Painter",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Mercator Report Painter",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Report writer",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Repository Information System",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "SAP Script",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Screen Painter",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Smart forms",
            'id_module' => $module15->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "ABAP Programming & Runtime Environment",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "ABAP Workbench",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Application Link Enabling",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Authorization System Monitoring with CCMS Workload Alert Monitor",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Basis Services/ Communication Interfaces",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Business Management",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Change and Transport System",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Client Server Technology",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Common Program Interface Communications",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Computer Aided Test Tool",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Computing Center Management System",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Controls & Control Framework",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Customizing",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Database Interface, Database Platforms",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Documentation & Translation Tools",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Electronic Data Interchange",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Fiori",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Front End Services",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Gateway",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "HANA",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Middleware",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Network Integration",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Object Linking & Embedding",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Operating System Platform",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Ready to Run R/3",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Remote Function Calls",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "SAPUI5",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Security",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Upgrade General",
            'id_module' => $module16->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "BI Platform",
            'id_module' => $module17->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "BI Suite – Business Explorer",
            'id_module' => $module17->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Business Objects",
            'id_module' => $module17->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Data Warehousing",
            'id_module' => $module17->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Design Build",
            'id_module' => $module17->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Development Technologies",
            'id_module' => $module17->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Info Cube",
            'id_module' => $module17->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "ODS Structures",
            'id_module' => $module17->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Application Link Enabling",
            'id_module' => $module18->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "SAP Business Workflow",
            'id_module' => $module18->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Application Platform",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Business Information Warehouse",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Business Intelligence",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Enterprise Portal",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Exchange Infrastructure",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Information Integration",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Knowledge Management",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Life Cycle Management",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Master data Management",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Mobile Engine",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "People Integration",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Portal Content",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Process Integration",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Security",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Solution Manager",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Visual Composer",
            'id_module' => $module19->id,
        ]);

        Submodule::create([
            'code' => " ",
            'name' => "Web Application Server",
            'id_module' => $module19->id,
        ]);
    }
}
