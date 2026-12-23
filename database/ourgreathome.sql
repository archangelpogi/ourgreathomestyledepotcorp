-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2026 at 02:50 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ourgreathome`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `excerpt` text NOT NULL,
  `type` enum('News','Promotion','Announcement') DEFAULT 'News',
  `department_name` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `publish_at` datetime DEFAULT current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1,
  `is_public` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `excerpt`, `type`, `department_name`, `publish_at`, `is_active`) VALUES
(1, 'CAPARAL Store Locations Now Open Across Cavite', 'Visit any of our 8 branches — Salitran, Langkaan, Kadiwa, General Trias, Paliparan, Silang, Imus, and Alfonso.', 'News', 'Marketing', '2026-12-21 15:16:41', 1),
(2, 'Upholstery & Custom Furniture Design Services', 'We make your home complete with custom-built sofas, beds, cabinets, and 100% easy installation.', 'Promotion', 'Sales & Service', '2026-12-21 15:16:41', 1),
(3, 'Quality Appliances & Furniture for Every Home', 'Trusted brands and durable home essentials available in-store and online.', 'Announcement', 'Procurement', '2026-12-21 15:16:41', 1);

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `contact_number` varchar(100) NOT NULL,
  `hours` varchar(150) DEFAULT 'Mon–Sun: 8:00 AM – 7:00 PM',
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `name`, `address`, `contact_number`, `hours`, `lat`, `lng`, `sort_order`, `is_active`) VALUES
(1, 'Salitran', 'Salitran, Dasmariñas City, Cavite', '0965 088 7640', 'Mon–Sun: 8:00 AM – 7:00 PM', 14.2645000, 120.9580000, 1, 1),
(2, 'Langkaan', 'Langkaan, Dasmariñas City, Cavite', '0992 700 2104', 'Mon–Sun: 8:00 AM – 7:00 PM', 14.2850000, 120.9480000, 2, 1),
(3, 'Kadiwa', 'Kadiwa, Dasmariñas City, Cavite', '0953 240 8455', 'Mon–Sun: 8:00 AM – 7:00 PM', 14.2720000, 120.9610000, 3, 1),
(4, 'General Trias', 'General Trias City, Cavite', '0951 889 5262', 'Mon–Sun: 8:00 AM – 7:00 PM', 14.3140000, 120.9070000, 4, 1),
(5, 'Paliparan', 'Paliparan, Dasmariñas City, Cavite', '0942 587 8841', 'Mon–Sun: 8:00 AM – 7:00 PM', 14.2900000, 120.9880000, 5, 1),
(6, 'Silang', 'Silang, Cavite', '0942 958 7716', 'Mon–Sun: 8:00 AM – 7:00 PM', 14.2300000, 120.9740000, 6, 1),
(7, 'Imus', 'Imus City, Cavite', '0942 471 8729', 'Mon–Sun: 8:00 AM – 7:00 PM', 14.3650000, 120.9310000, 7, 1),
(8, 'Alfonso', 'Alfonso, Cavite', '0960 043 9548', 'Mon–Sun: 8:00 AM – 7:00 PM', 14.1400000, 120.8520000, 8, 1),
(9, 'Dasmariñas', '', '', 'Mon–Sun: 8:00 AM – 7:00 PM', NULL, NULL, 9, 1);

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `logo`, `website`, `description`, `sort_order`, `is_active`) VALUES
(1, 'Panasonic', NULL, 'https://panasonic.com', 'Appliances & air conditioning', 1, 1),
(2, 'Samsung', NULL, 'https://samsung.com', 'Appliances & electronics', 2, 1),
(3, 'LG', NULL, 'https://lg.com', 'Home appliances & electronics', 3, 1),
(4, 'Sharp', NULL, 'https://sharp.ph', 'Appliances & office equipment', 4, 1),
(5, 'Midea', NULL, 'https://midea.com', 'Air conditioners & home appliances', 5, 1),
(6, 'Omron', NULL, 'https://omronhealthcare.com', 'Medical & BP monitors', 6, 1),
(7, 'Dell', NULL, 'https://dell.com', 'Computers & IT equipment', 7, 1),
(8, 'HP', NULL, 'https://hp.com', 'Computers & printers', 8, 1),
(9, 'Makita', NULL, 'https://makita.com', 'Power tools & hardware', 9, 1),
(10, '3M', NULL, 'https://3m.com', 'Safety & industrial supplies', 10, 1),
(11, 'Uratex', NULL, 'https://uratex.com.ph', 'Foam & furniture components', 11, 1),
(12, 'Philips', NULL, 'https://philips.com', 'Lighting & healthcare', 12, 1);

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(60) DEFAULT 'bi-bag-check',
  `link_anchor` varchar(100) DEFAULT '#contact',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `title`, `description`, `icon`, `link_anchor`, `sort_order`, `is_active`) VALUES
(1, 'Product Catalog', 'Browse appliances, furniture, and home essentials across all categories.', 'bi-grid-3x3-gap', '#catalog', 1, 1),
(2, 'Product Information', 'View descriptions and specifications before sending an inquiry.', 'bi-info-circle', '#catalog', 2, 1),
(3, 'Branch Directory', 'Find the CAPARAL branch nearest you.', 'bi-geo-alt', '#branches', 3, 1),
(4, 'Customer Inquiry', 'Send product or service inquiries to our team.', 'bi-chat-dots', '#contact', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `icon` varchar(60) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `icon`, `name`, `description`, `sort_order`, `is_active`) VALUES
(1, 'bi-megaphone', 'Marketing', 'Brand management, promotions, events, and public communications.', 1, 1),
(2, 'bi-truck', 'Procurement', 'Supplier relations, quotations, and strategic purchasing.', 2, 1),
(3, 'bi-people', 'Human Resources', 'Recruitment, employee relations, and career development.', 3, 1),
(4, 'bi-cpu', 'Information Technology', 'Systems, website administration, and technical support.', 4, 1),
(5, 'bi-briefcase', 'Administration', 'Corporate governance, general inquiries, and operations.', 5, 1),
(6, 'bi-house-check', 'Sales & Service', 'Customer support and branch-level service excellence.', 6, 1),
(7, '', 'IT Intern', '', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(60) DEFAULT 'bi-person',
  `link_anchor` varchar(100) DEFAULT '#contact',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `title`, `description`, `icon`, `link_anchor`, `sort_order`, `is_active`) VALUES
(1, 'Company Announcements', 'Latest updates, memos, and internal notices across departments.', 'bi-megaphone', '#news', 1, 1),
(2, 'Activities & Events', 'Upcoming company events, workshops, and branch activities.', 'bi-calendar-event', '#events', 2, 1),
(3, 'Departments', 'Explore teams and operational areas of CAPARAL.', 'bi-diagram-3', '#departments', 3, 1),
(4, 'Employee Portal', 'Secure access for authorized company personnel.', 'bi-shield-lock', '#portal', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `event_date` datetime NOT NULL,
  `location` varchar(200) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `event_date`, `location`, `is_active`) VALUES
(1, 'Home Makeover & Furniture Design Demo', '2027-01-18 10:00:00', 'Salitran Branch', 1),
(2, 'Appliance & Upholstery Showcase', '2027-02-14 09:00:00', 'Imus Branch', 1),
(3, 'Custom Furniture Consultation Day', '2027-03-08 09:00:00', 'General Trias Branch', 1);

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `reference_no` varchar(30) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `company` varchar(150) DEFAULT NULL,
  `inquiry_type` varchar(100) NOT NULL DEFAULT 'General Contact',
  `product_or_service` varchar(200) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('New','In Progress','Resolved','Closed') DEFAULT 'New',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inquiry_types`
--

CREATE TABLE `inquiry_types` (
  `id` int(11) NOT NULL,
  `label` varchar(120) NOT NULL,
  `recipient` varchar(120) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiry_types`
--

INSERT INTO `inquiry_types` (`id`, `label`, `recipient`, `sort_order`, `is_active`) VALUES
(1, 'Supplier Inquiry', 'Procurement', 1, 1),
(2, 'Request a Quotation', 'IT / Sales', 2, 1),
(3, 'Partnership Inquiry', 'Marketing', 3, 1),
(4, 'General Contact', 'Admin', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `success` tinyint(1) DEFAULT 0,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `email`, `ip_address`, `success`, `attempted_at`) VALUES
(1, 'admin@ourgreathomestyle.com', '::1', 0, '2026-12-22 05:32:40'),
(2, 'admin@ourgreathomestyle.com', '::1', 1, '2026-12-22 05:32:51'),
(3, 'clarissa.oghsdc@gmail.com', '::1', 1, '2026-12-22 06:53:17'),
(4, 'admin@ourgreathomestyle.com', '::1', 1, '2026-12-22 07:18:41'),
(5, 'admin@ourgreathomestyle.com', '::1', 1, '2026-12-23 00:22:54'),
(6, 'admin@ourgreathomestyle.com', '::1', 1, '2026-12-23 00:53:55');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `menu_name` varchar(100) NOT NULL,
  `icon` varchar(60) DEFAULT NULL,
  `url` varchar(150) NOT NULL,
  `permission_required` varchar(100) DEFAULT NULL,
  `module` varchar(50) NOT NULL,
  `section` enum('WORKSPACE','PEOPLE & UPDATES','ADMIN') DEFAULT 'WORKSPACE',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `menu_name`, `icon`, `url`, `permission_required`, `module`, `section`, `sort_order`, `is_active`) VALUES
(1, 'Dashboard', 'bi-speedometer2', 'views/dashboard', 'dashboard_view', 'dashboard', 'WORKSPACE', 1, 1),
(2, 'Announcements', 'bi-megaphone', 'views/announcements', NULL, 'announcements', 'WORKSPACE', 2, 1),
(3, 'Messages / RFQ', 'bi-chat-dots', 'views/messages', 'messages_view', 'messages', 'WORKSPACE', 3, 1),
(4, 'Products', 'bi-box-seam', 'views/products', 'products_view', 'products', 'WORKSPACE', 4, 1),
(5, 'Services', 'bi-tools', 'views/services', 'services_view', 'services', 'WORKSPACE', 5, 1),
(6, 'Branches', 'bi-geo-alt', 'views/branches', 'branches_view', 'branches', 'PEOPLE & UPDATES', 1, 1),
(7, 'Brands', 'bi-award', 'views/brands', 'brands_view', 'brands', 'PEOPLE & UPDATES', 2, 1),
(8, 'Users', 'bi-people', 'views/users', 'users_view', 'users', 'PEOPLE & UPDATES', 3, 1),
(9, 'Roles & Permissions', 'bi-shield-lock', 'views/roles', 'roles_view', 'roles', 'ADMIN', 1, 1),
(10, 'Settings', 'bi-gear', 'views/settings', 'settings_view', 'settings', 'ADMIN', 2, 1),
(11, 'Audit Log', 'bi-file-text', 'views/audit_log', 'audit_log_view', 'audit_log', 'ADMIN', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `nav_links`
--

CREATE TABLE `nav_links` (
  `id` int(11) NOT NULL,
  `label` varchar(100) NOT NULL,
  `anchor` varchar(100) NOT NULL,
  `is_cta` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nav_links`
--

INSERT INTO `nav_links` (`id`, `label`, `anchor`, `is_cta`, `sort_order`, `is_active`) VALUES
(1, 'Home', '#', 0, 1, 1),
(2, 'About', '#about', 0, 2, 1),
(3, 'Catalog', '#catalog', 0, 3, 1),
(4, 'Services', '#services', 0, 4, 1),
(5, 'Events', '#events', 0, 5, 1),
(6, 'Branches', '#branches', 0, 6, 1),
(7, 'Inquire', '#contact', 1, 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `partnerships`
--

CREATE TABLE `partnerships` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(60) DEFAULT 'bi-handshake',
  `link_anchor` varchar(100) DEFAULT '#contact',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `partnerships`
--

INSERT INTO `partnerships` (`id`, `title`, `description`, `icon`, `link_anchor`, `sort_order`, `is_active`) VALUES
(1, 'Retail & Brand Partnerships', 'Bring your brand to CAPARAL branches across Cavite with co-marketing and display opportunities.', 'bi-shop', '#contact', 1, 1),
(2, 'Custom Furniture & Upholstery Partners', 'Collaborate on custom furniture design and reupholstery projects.', 'bi-rulers', '#contact', 2, 1),
(3, 'Installation & Service Partners', 'Partner with our team for delivery, installation, and after-sales service.', 'bi-tools', '#contact', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `permission_name` varchar(100) NOT NULL,
  `module` varchar(50) NOT NULL,
  `action` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `permission_name`, `module`, `action`) VALUES
(1, 'dashboard_view', 'dashboard', 'view'),
(2, 'announcements_view', 'announcements', 'view'),
(3, 'announcements_create', 'announcements', 'create'),
(4, 'announcements_edit', 'announcements', 'edit'),
(5, 'announcements_delete', 'announcements', 'delete'),
(6, 'announcements_approve', 'announcements', 'approve'),
(7, 'announcements_publish', 'announcements', 'publish'),
(8, 'messages_view', 'messages', 'view'),
(9, 'messages_edit', 'messages', 'edit'),
(10, 'products_view', 'products', 'view'),
(11, 'products_create', 'products', 'create'),
(12, 'products_edit', 'products', 'edit'),
(13, 'products_delete', 'products', 'delete'),
(14, 'services_view', 'services', 'view'),
(15, 'services_edit', 'services', 'edit'),
(16, 'branches_view', 'branches', 'view'),
(17, 'branches_edit', 'branches', 'edit'),
(18, 'brands_view', 'brands', 'view'),
(19, 'brands_edit', 'brands', 'edit'),
(20, 'users_view', 'users', 'view'),
(21, 'users_create', 'users', 'create'),
(22, 'users_edit', 'users', 'edit'),
(23, 'users_delete', 'users', 'delete'),
(24, 'roles_view', 'roles', 'view'),
(25, 'roles_edit', 'roles', 'edit'),
(26, 'settings_view', 'settings', 'view'),
(27, 'settings_edit', 'settings', 'edit'),
(28, 'audit_log_view', 'audit_log', 'view');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `short_description` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `specifications`, `image`, `is_featured`, `sort_order`, `is_active`) VALUES
(1, 1, 'Inverter Split-Type Air Conditioner', 'inverter-split-ac', 'Energy-efficient cooling with quiet operation.', 'Ideal for bedrooms and living spaces.', 'Capacity: 1.0–2.0 HP | Inverter: Yes', NULL, 1, 1, 1),
(2, 1, 'Multi-Door Refrigerator', 'multi-door-refrigerator', 'Spacious smart cooling zones.', 'Dedicated compartments.', 'Capacity: 450–600L | No Frost: Yes', NULL, 1, 2, 1),
(3, 2, 'Modern L-Shaped Fabric Sofa', 'l-shaped-fabric-sofa', 'Sectional seating for modern homes.', 'High-density foam cushions.', 'Material: Fabric / Leatherette', NULL, 1, 3, 1),
(4, 2, '6-Seater Dining Set', 'six-seater-dining-set', 'Warm contemporary dining table with chairs.', 'Built with durable tabletop and sturdy legs.', 'Table: 160cm x 90cm | Chairs: 6', NULL, 1, 4, 1),
(5, 3, 'Digital Blood Pressure Monitor', 'digital-bp-monitor', 'Clinically validated upper-arm BP monitor.', 'Automatic inflation, irregular heartbeat detection.', 'Type: Upper-Arm | Memory: 2 Users x 60 Readings', NULL, 1, 5, 1),
(6, 4, 'Pulse Oximeter', 'pulse-oximeter', 'Fingertip SpO2 and pulse rate monitor.', 'Compact and portable.', 'Display: OLED | SpO2: 70–100%', NULL, 0, 6, 1),
(7, 5, 'Business Desktop Computer Set', 'desktop-computer-set', 'Complete office desktop.', 'Configured for corporate productivity.', 'CPU: i5 / Ryzen 5 | RAM: 16GB | 512GB SSD', NULL, 1, 7, 1),
(8, 7, 'Heavy-Duty Steel Rebar', 'steel-rebar', 'Deformed steel bars for construction.', 'Compliant with PH standards.', 'Grade 40/60 | 6m–12m | 10mm–32mm', NULL, 0, 8, 1),
(9, 8, 'Cordless Power Drill Set', 'cordless-power-drill', '20V brushless drill with accessories.', 'Reliable for shop and site use.', '20V | 13mm chuck | 2 batteries', NULL, 0, 9, 1),
(10, 10, 'LED Panel Light', 'led-panel-light', 'Slim recessed LED panel for offices.', 'Uniform illumination.', '18W / 24W | 600x600mm', NULL, 0, 10, 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `icon` varchar(60) DEFAULT 'bi-box',
  `description` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `name`, `slug`, `icon`, `description`, `sort_order`, `is_active`) VALUES
(1, 'Appliances', 'appliances', 'bi-plug', 'Airconditioners, refrigerators, washing machines, and kitchen appliances.', 1, 1),
(2, 'Furniture', 'furniture', 'bi-lamp', 'Sofas, beds, dining sets, cabinets, and home furnishings.', 2, 1),
(3, 'Medical & Dental Equipment', 'medical-dental', 'bi-heart-pulse', 'Blood pressure monitors, hospital equipment, diagnostic tools.', 3, 1),
(4, 'Medical Supplies', 'medical-supplies', 'bi-capsule', 'Laboratory instruments, medical consumables, and safety products.', 4, 1),
(5, 'Information Technology', 'it-equipment', 'bi-cpu', 'Computers, servers, peripherals, and IT accessories.', 5, 1),
(6, 'Communication Equipment', 'communication', 'bi-router', 'Routers, switches, telecommunications, and audio-visual equipment.', 6, 1),
(7, 'Construction Materials', 'construction-materials', 'bi-bricks', 'Cement, steel, hardware, and general construction supplies.', 7, 1),
(8, 'Hardware & Tools', 'hardware-tools', 'bi-wrench', 'Power tools, hand tools, fasteners, and industrial hardware.', 8, 1),
(9, 'Office Equipment & Supplies', 'office-supplies', 'bi-printer', 'Printers, scanners, paper, consumables, and office devices.', 9, 1),
(10, 'Electrical Supplies', 'electrical', 'bi-lightning-charge', 'Wires, switches, lighting components, and electrical systems.', 10, 1),
(11, 'Industrial Machinery', 'industrial-machinery', 'bi-gear', 'Pumps, compressors, machine tools, and industrial equipment.', 11, 1),
(12, 'Safety & Security Equipment', 'safety-security', 'bi-shield-check', 'Fire safety, surveillance, occupational safety, and protective gear.', 12, 1),
(13, 'Janitorial Supplies', 'janitorial', 'bi-bucket', 'Cleaning materials, equipment, and maintenance supplies.', 13, 1),
(14, 'Kitchenware & Food Service', 'kitchenware', 'bi-egg-fried', 'Commercial kitchen tools, institutional food service equipment.', 14, 1),
(15, 'Agriculture & Farm Supplies', 'agriculture', 'bi-flower1', 'Fertilizers, seeds, feeds, machinery, and agricultural chemicals.', 15, 1),
(16, 'Vehicles & Parts', 'vehicles-parts', 'bi-truck', 'Vehicle units, spare parts, and maintenance services.', 16, 1),
(17, 'Printing & Signage', 'printing-signage', 'bi-signpost', 'Printing services, supplies, signage, and promotional materials.', 17, 1),
(18, 'Corporate Giveaways & Tokens', 'giveaways-tokens', 'bi-gift', 'Corporate gifts, tokens, awards, and promotional items.', 18, 1),
(19, 'General Merchandise', 'general-merchandise', 'bi-box-seam', 'General supplies, grocery items, and miscellaneous products.', 19, 1),
(20, 'Textiles & Garments', 'textiles-garments', 'bi-bag', 'Uniforms, linens, towels, and garment supplies.', 20, 1);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_system` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `slug`, `description`, `is_system`) VALUES
(1, 'Super Administrator', 'super_admin', 'Full access', 1),
(2, 'IT Administrator', 'it_admin', 'Manages users & settings', 1),
(3, 'Marketing', 'marketing', 'Announcements, events, media', 1),
(4, 'HR', 'hr', 'Job posts, messages', 1),
(5, 'Procurement', 'procurement', 'Supplier & RFQ messages', 1),
(6, 'Content Editor', 'content_editor', 'Creates/edits content', 1),
(7, 'Approver', 'approver', 'Reviews & approves', 1),
(8, 'Viewer', 'viewer', 'Read-only', 1);

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES
(12, 1, 1),
(6, 1, 2),
(2, 1, 3),
(4, 1, 4),
(3, 1, 5),
(1, 1, 6),
(5, 1, 7),
(14, 1, 8),
(13, 1, 9),
(18, 1, 10),
(15, 1, 11),
(17, 1, 12),
(16, 1, 13),
(22, 1, 14),
(21, 1, 15),
(9, 1, 16),
(8, 1, 17),
(11, 1, 18),
(10, 1, 19),
(28, 1, 20),
(25, 1, 21),
(27, 1, 22),
(26, 1, 23),
(20, 1, 24),
(19, 1, 25),
(24, 1, 26),
(23, 1, 27),
(7, 1, 28),
(135, 2, 1),
(129, 2, 2),
(136, 2, 8),
(137, 2, 10),
(139, 2, 14),
(132, 2, 16),
(131, 2, 17),
(134, 2, 18),
(133, 2, 19),
(144, 2, 20),
(142, 2, 21),
(143, 2, 22),
(138, 2, 24),
(141, 2, 26),
(140, 2, 27),
(130, 2, 28),
(149, 3, 1),
(147, 3, 2),
(145, 3, 3),
(146, 3, 4),
(151, 3, 8),
(150, 3, 9),
(152, 3, 10),
(153, 3, 14),
(148, 3, 18),
(79, 4, 1),
(78, 4, 2),
(81, 4, 8),
(80, 4, 9),
(82, 4, 20),
(86, 5, 1),
(85, 5, 2),
(88, 5, 8),
(87, 5, 9),
(89, 5, 10),
(97, 6, 1),
(94, 6, 2),
(92, 6, 3),
(93, 6, 4),
(100, 6, 10),
(98, 6, 11),
(99, 6, 12),
(101, 6, 14),
(95, 6, 16),
(96, 6, 18),
(112, 7, 1),
(109, 7, 2),
(107, 7, 6),
(108, 7, 7),
(113, 7, 10),
(114, 7, 14),
(110, 7, 16),
(111, 7, 18),
(125, 8, 1),
(122, 8, 2),
(126, 8, 10),
(127, 8, 14),
(123, 8, 16),
(124, 8, 18);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(60) DEFAULT 'bi-tools',
  `category` varchar(100) DEFAULT 'General Service',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `icon`, `category`, `sort_order`, `is_active`) VALUES
(1, 'Blood Pressure Monitoring Service', 'On-site or branch-based BP monitoring using calibrated digital monitors.', 'bi-heart-pulse', 'Healthcare & Wellness', 1, 1),
(2, 'Custom Furniture Design', 'Made-to-fit cabinets, wardrobes, beds, and desks.', 'bi-rulers', 'Furniture & Fabrication', 2, 1),
(3, 'Upholstery Service', 'Reupholstery and repair for sofas, chairs, beds, and office seating.', 'bi-lamp', 'Furniture & Fabrication', 3, 1),
(4, 'Precision Machining & Fabrication', 'Custom metal parts, brackets, frames, and machine components.', 'bi-gear-wide-connected', 'Industrial & Machining', 4, 1),
(5, '100% Easy Installation', 'Delivery and installation of appliances, furniture, IT equipment, and fixtures.', 'bi-tools', 'Installation & Support', 5, 1),
(6, 'Preventive Maintenance', 'Scheduled inspection and maintenance for air-conditioning and office equipment.', 'bi-shield-check', 'Maintenance', 6, 1),
(7, 'IT Setup & Structured Cabling', 'Network setup, structured cabling, CCTV installation, and office IT deployment.', 'bi-diagram-3', 'IT & Communication', 7, 1),
(8, 'Calibration & Testing', 'Calibration of medical devices, measuring instruments, and diagnostic equipment.', 'bi-speedometer2', 'Testing & Calibration', 8, 1);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('about_text', 'CAPARAL is a trusted home depot serving Cavite with appliances, furniture, and home styling services.'),
('brand_name', 'CAPARAL Appliances & Furniture'),
('contact_email', 'corporatesalescaparal@gmail.com'),
('email', 'info@ourgreathome.com'),
('facebook_link', 'https://facebook.com/caparal'),
('hero_text', 'Our Great Home Style Depot Corp. (CAPARAL) brings quality appliances, custom furniture, and complete home styling services to families, businesses, partners, and suppliers across Cavite.'),
('hero_title', 'Your Trusted Appliances & Furniture Depot in Cavite.'),
('hotline', '0995 095 7540 / 0995 627 1080'),
('location', 'Cavite, Philippines'),
('messenger_link', 'https://m.me/caparal'),
('mission', 'To provide accessible, quality home improvement and lifestyle products while creating value for our customers, partners, and community.'),
('site_name', 'Our Great Home Style Depot Corp.'),
('store_link', 'https://caparal-store.com'),
('tagline', 'We Make Your Home Complete'),
('values_text', 'Integrity, service excellence, teamwork, innovation, and commitment to our customers and community.'),
('viber_link', 'viber://chat?number=%2B639950957540'),
('vision', 'To be the most trusted home style depot in Cavite and beyond — known for reliability, service, and strong partnerships.'),
('whatsapp_link', 'https://wa.me/639950957540');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(60) DEFAULT 'bi-truck',
  `link_anchor` varchar(100) DEFAULT '#contact',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `title`, `description`, `icon`, `link_anchor`, `sort_order`, `is_active`) VALUES
(1, 'Appliance & Furniture Suppliers', 'We work with local and imported brands to keep quality products available across all branches.', 'bi-box-seam', '#contact', 1, 1),
(2, 'IT & Office Equipment Suppliers', 'Suppliers of computers, peripherals, and office equipment can request quotations.', 'bi-cpu', '#contact', 2, 1),
(3, 'Logistics & Delivery Partners', 'Coordinate warehousing, delivery, and branch replenishment with our operations team.', 'bi-truck', '#contact', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `must_change_password` tinyint(1) DEFAULT 0,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `department_id`, `branch_id`, `status`, `must_change_password`, `last_login`, `created_at`) VALUES
(1, 'Super Administrator', 'admin@ourgreathomestyle.com', '$2y$10$SqJ2VZOzJb6dxm/yhL0x9ONrktyERSbRR/EVEa7LNcyqZYC7BeyNG', NULL, NULL, 'Active', 0, '2026-12-23 08:53:55', '2026-12-22 05:20:42'),
(2, 'Clarissa Navanes', 'clarissa.oghsdc@gmail.com', '$2y$10$ETniPbRkYqZJ3TeFL2kIZ.yKSulUkKksypAkd0f85fjUYimRxDI62', NULL, NULL, 'Active', 1, '2026-12-22 14:53:17', '2026-12-22 06:16:21'),
(3, 'Reynalyn Pacatang', 'reynalyn.oghsdc@gmail.com', '$2y$10$.Cj7Odub27sskyj98clGVe8L3ahsX.mYdEuMp.jY3qnz.FeF3wH5i', 7, 9, 'Active', 1, NULL, '2026-12-22 06:28:42');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id`, `user_id`, `role_id`, `assigned_at`) VALUES
(1, 1, 1, '2026-12-22 05:20:42'),
(5, 3, 2, '2026-12-22 06:28:42'),
(6, 3, 3, '2026-12-22 06:28:42'),
(7, 2, 2, '2026-12-22 06:29:47'),
(8, 2, 3, '2026-12-22 06:29:47'),
(9, 2, 5, '2026-12-22 06:29:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference_no` (`reference_no`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `inquiry_types`
--
ALTER TABLE `inquiry_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email_time` (`email`,`attempted_at`),
  ADD KEY `idx_ip_time` (`ip_address`,`attempted_at`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nav_links`
--
ALTER TABLE `nav_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `partnerships`
--
ALTER TABLE `partnerships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permission_name` (`permission_name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_role_perm` (`role_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_user_role` (`user_id`,`role_id`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inquiry_types`
--
ALTER TABLE `inquiry_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `nav_links`
--
ALTER TABLE `nav_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `partnerships`
--
ALTER TABLE `partnerships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=154;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD CONSTRAINT `inquiries_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
