-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2026 at 05:23 AM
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
  `created_by` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `publish_at` datetime DEFAULT current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1,
  `is_public` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `excerpt`, `type`, `department_name`, `created_by`, `image`, `publish_at`, `is_active`, `is_public`) VALUES
(1, 'CAPARAL Store Locations Now Open Across Cavite', 'Visit any of our 8 branches — Salitran, Langkaan, Kadiwa, General Trias, Paliparan, Silang, Imus, and Alfonso.', 'News', 'Marketing', NULL, NULL, '2026-12-21 15:16:41', 1, 1),
(2, 'Upholstery & Custom Furniture Design Services', 'We make your home complete with custom-built sofas, beds, cabinets, and 100% easy installation.', 'Promotion', 'Sales & Service', NULL, NULL, '2026-12-21 15:16:41', 1, 1),
(3, 'Quality Appliances & Furniture for Every Home', 'Trusted brands and durable home essentials available in-store and online.', 'Announcement', 'Procurement', NULL, NULL, '2026-12-21 15:16:41', 1, 1),
(5, 'Glenda Caroling', 'Namamasko po', 'Announcement', 'Corporate department', 1, NULL, '2026-12-23 10:07:58', 1, 0);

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
(0, 'admin@ourgreathomestyle.com', '::1', 0, '2026-12-23 01:24:26'),
(0, 'admin@ourgreathomestyle.com', '::1', 1, '2026-12-23 01:25:21'),
(0, 'admin@ourgreathomestyle.com', '::1', 1, '2026-12-23 04:06:51');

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
(1, 1, 'Inverter Split-Type Air Conditioner', 'inverter-split-ac', 'Energy-efficient cooling with quiet operation.', 'Ideal for bedrooms and living spaces.', 'Capacity: 1.0–2.0 HP | Inverter: Yes', NULL, 1, 1, 0),
(2, 1, 'Multi-Door Refrigerator', 'multi-door-refrigerator', 'Spacious smart cooling zones.', 'Dedicated compartments.', 'Capacity: 450–600L | No Frost: Yes', NULL, 1, 2, 1),
(3, 2, 'Modern L-Shaped Fabric Sofa', 'l-shaped-fabric-sofa', 'Sectional seating for modern homes.', 'High-density foam cushions.', 'Material: Fabric / Leatherette', NULL, 1, 3, 1),
(4, 2, '6-Seater Dining Set', 'six-seater-dining-set', 'Warm contemporary dining table with chairs.', 'Built with durable tabletop and sturdy legs.', 'Table: 160cm x 90cm | Chairs: 6', NULL, 1, 4, 1),
(5, 3, 'Digital Blood Pressure Monitor', 'digital-bp-monitor', 'Clinically validated upper-arm BP monitor.', 'Automatic inflation, irregular heartbeat detection.', 'Type: Upper-Arm | Memory: 2 Users x 60 Readings', NULL, 1, 5, 1),
(6, 4, 'Pulse Oximeter', 'pulse-oximeter', 'Fingertip SpO2 and pulse rate monitor.', 'Compact and portable.', 'Display: OLED | SpO2: 70–100%', NULL, 0, 6, 1),
(7, 5, 'Business Desktop Computer Set', 'desktop-computer-set', 'Complete office desktop.', 'Configured for corporate productivity.', 'CPU: i5 / Ryzen 5 | RAM: 16GB | 512GB SSD', NULL, 1, 7, 1),
(8, 7, 'Heavy-Duty Steel Rebar', 'steel-rebar', 'Deformed steel bars for construction.', 'Compliant with PH standards.', 'Grade 40/60 | 6m–12m | 10mm–32mm', NULL, 0, 8, 1),
(9, 8, 'Cordless Power Drill Set', 'cordless-power-drill', '20V brushless drill with accessories.', 'Reliable for shop and site use.', '20V | 13mm chuck | 2 batteries', NULL, 0, 9, 1),
(10, 10, 'LED Panel Light', 'led-panel-light', 'Slim recessed LED panel for offices.', 'Uniform illumination.', '18W / 24W | 600x600mm', NULL, 0, 10, 1),
(11, 69, 'ErgoFlex Mesh Office Chair', 'ergoflex-mesh-office-chair', 'Ergonomic mesh-back office chair with adjustable height and padded seat.', 'The ErgoFlex Mesh Office Chair is designed for comfort during long working hours. Its breathable mesh back helps keep you cool, while the padded seat and armrests provide support. The swivel base and smooth-rolling casters make it easy to move around your workspace.', 'Back: Breathable mesh\r\nSeat: Padded fabric\r\nBase: 5-star with casters\r\nHeight: Adjustable\r\nSwivel: 360 degrees\r\nWeight capacity: 120 kg\r\nColor: Dark gray', 'a0edaabec31851bbe08d86b785d2d0cc.webp', 1, 3, 1),
(12, 29, 'AquaPure Stainless Steel Water Dispenser', 'aquapure-stainless-steel-water-dispenser', 'Freestanding hot and cold water dispenser for offices and homes.', 'The AquaPure Water Dispenser provides hot and cold water from a compact, freestanding unit. Its stainless steel tanks and child-safety lock on the hot tap make it practical for offices, pantries and family homes. A removable drip tray keeps cleanup simple.', 'Type: Freestanding, top-load\r\nTaps: Hot and cold\r\nTank material: Stainless steel\r\nPower: 220V, 60Hz\r\nHeating power: 500W\r\nCooling power: 90W\r\nSafety: Child lock on hot tap\r\nColor: White and silver', '8d05a888a97ffef5acfdf4362b15d1ab.webp', 1, 4, 1);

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
(1, 'Appliances', 'appliances', 'bi-plug', 'Airconditioners, refrigerators, washing machines, and kitchen appliances.', 1, 0),
(2, 'Furniture', 'furniture', 'bi-lamp', 'Sofas, beds, dining sets, cabinets, and home furnishings.', 2, 0),
(3, 'Medical & Dental Equipment', 'medical-dental', 'bi-heart-pulse', 'Blood pressure monitors, hospital equipment, diagnostic tools.', 3, 0),
(4, 'Medical Supplies', 'medical-supplies', 'bi-capsule', 'Laboratory instruments, medical consumables, and safety products.', 4, 0),
(5, 'Information Technology', 'it-equipment', 'bi-cpu', 'Computers, servers, peripherals, and IT accessories.', 5, 0),
(6, 'Communication Equipment', 'communication', 'bi-router', 'Routers, switches, telecommunications, and audio-visual equipment.', 6, 0),
(7, 'Construction Materials', 'construction-materials', 'bi-bricks', 'Cement, steel, hardware, and general construction supplies.', 7, 0),
(8, 'Hardware & Tools', 'hardware-tools', 'bi-wrench', 'Power tools, hand tools, fasteners, and industrial hardware.', 8, 0),
(9, 'Office Equipment & Supplies', 'office-supplies', 'bi-printer', 'Printers, scanners, paper, consumables, and office devices.', 9, 0),
(10, 'Electrical Supplies', 'electrical', 'bi-lightning-charge', 'Wires, switches, lighting components, and electrical systems.', 10, 0),
(11, 'Industrial Machinery', 'industrial-machinery', 'bi-gear', 'Pumps, compressors, machine tools, and industrial equipment.', 11, 0),
(12, 'Safety & Security Equipment', 'safety-security', 'bi-shield-check', 'Fire safety, surveillance, occupational safety, and protective gear.', 12, 0),
(13, 'Janitorial Supplies', 'janitorial', 'bi-bucket', 'Cleaning materials, equipment, and maintenance supplies.', 13, 0),
(14, 'Kitchenware & Food Service', 'kitchenware', 'bi-egg-fried', 'Commercial kitchen tools, institutional food service equipment.', 14, 0),
(15, 'Agriculture & Farm Supplies', 'agriculture', 'bi-flower1', 'Fertilizers, seeds, feeds, machinery, and agricultural chemicals.', 15, 0),
(16, 'Vehicles & Parts', 'vehicles-parts', 'bi-truck', 'Vehicle units, spare parts, and maintenance services.', 16, 0),
(17, 'Printing & Signage', 'printing-signage', 'bi-signpost', 'Printing services, supplies, signage, and promotional materials.', 17, 0),
(18, 'Corporate Giveaways & Tokens', 'giveaways-tokens', 'bi-gift', 'Corporate gifts, tokens, awards, and promotional items.', 18, 0),
(19, 'General Merchandise', 'general-merchandise', 'bi-box-seam', 'General supplies, grocery items, and miscellaneous products.', 19, 0),
(20, 'Textiles & Garments', 'textiles-garments', 'bi-bag', 'Uniforms, linens, towels, and garment supplies.', 20, 0),
(21, 'Advertising Agency Services', 'official-001-advertising-agency-services', 'bi-box', NULL, 1, 1),
(22, 'Agricultural Chemicals', 'official-002-agricultural-chemicals', 'bi-box', NULL, 2, 1),
(23, 'Agricultural Machinery and Equipment', 'official-003-agricultural-machinery-and-equipment', 'bi-box', NULL, 3, 1),
(24, 'Agricultural Products (Seeds, Seedlings, Plants...)', 'official-004-agricultural-products-seeds-seedlings-plants', 'bi-box', NULL, 4, 1),
(25, 'Airconditioning and Airconditioning Systems', 'official-005-airconditioning-and-airconditioning-systems', 'bi-box', NULL, 5, 1),
(26, 'Airconditioning Maintenance Services', 'official-006-airconditioning-maintenance-services', 'bi-box', NULL, 6, 1),
(27, 'Ammunitions and Explosives', 'official-007-ammunitions-and-explosives', 'bi-box', NULL, 7, 1),
(28, 'Animal Feeds', 'official-008-animal-feeds', 'bi-box', NULL, 8, 1),
(29, 'Appliances', 'official-009-appliances', 'bi-box', NULL, 9, 1),
(30, 'Architectural Design', 'official-010-architectural-design', 'bi-box', NULL, 10, 1),
(31, 'Arts and Crafts Accessories and Supplies', 'official-011-arts-and-crafts-accessories-and-supplies', 'bi-box', NULL, 11, 1),
(32, 'Audio and Visual Equipment', 'official-012-audio-and-visual-equipment', 'bi-box', NULL, 12, 1),
(33, 'Aviation Products', 'official-013-aviation-products', 'bi-box', NULL, 13, 1),
(34, 'Bedclothes, Linens and Towels', 'official-014-bedclothes-linens-and-towels', 'bi-box', NULL, 14, 1),
(35, 'Books, Maps and Other Publications', 'official-015-books-maps-and-other-publications', 'bi-box', NULL, 15, 1),
(36, 'Cargo Forwarding and Hauling Services', 'official-016-cargo-forwarding-and-hauling-services', 'bi-box', NULL, 16, 1),
(37, 'Catering Services', 'official-017-catering-services', 'bi-box', NULL, 17, 1),
(38, 'Chemicals and Chemical Products', 'official-018-chemicals-and-chemical-products', 'bi-box', NULL, 18, 1),
(39, 'Communication Equipment', 'official-019-communication-equipment', 'bi-box', NULL, 19, 1),
(40, 'Communication Equipment & Parts and Accessories', 'official-020-communication-equipment-parts-and-accessories', 'bi-box', NULL, 20, 1),
(41, 'Computer Furniture', 'official-021-computer-furniture', 'bi-box', NULL, 21, 1),
(42, 'Construction Equipment', 'official-022-construction-equipment', 'bi-box', NULL, 22, 1),
(43, 'Construction Management Services', 'official-023-construction-management-services', 'bi-box', NULL, 23, 1),
(44, 'Construction Materials and Supplies', 'official-024-construction-materials-and-supplies', 'bi-box', NULL, 24, 1),
(45, 'Construction Projects', 'official-025-construction-projects', 'bi-box', NULL, 25, 1),
(46, 'Consulting Services', 'official-026-consulting-services', 'bi-box', NULL, 26, 1),
(47, 'Corporate Giveaways', 'official-027-corporate-giveaways', 'bi-box', NULL, 27, 1),
(48, 'Dairy Products', 'official-028-dairy-products', 'bi-box', NULL, 28, 1),
(49, 'Diagnostic and Laboratory Services', 'official-029-diagnostic-and-laboratory-services', 'bi-box', NULL, 29, 1),
(50, 'Drugs and Medicines', 'official-030-drugs-and-medicines', 'bi-box', NULL, 30, 1),
(51, 'Editorial, Design, Graphic and Fine Art Services', 'official-031-editorial-design-graphic-and-fine-art-services', 'bi-box', NULL, 31, 1),
(52, 'Education and Training Services', 'official-032-education-and-training-services', 'bi-box', NULL, 32, 1),
(53, 'Educational Materials and Supplies', 'official-033-educational-materials-and-supplies', 'bi-box', NULL, 33, 1),
(54, 'Electrical Supplies', 'official-034-electrical-supplies', 'bi-box', NULL, 34, 1),
(55, 'Electrical Systems and Lighting Components', 'official-035-electrical-systems-and-lighting-components', 'bi-box', NULL, 35, 1),
(56, 'Electronic Parts and Components', 'official-036-electronic-parts-and-components', 'bi-box', NULL, 36, 1),
(57, 'Engineering and Laboratory Testing Equipment', 'official-037-engineering-and-laboratory-testing-equipment', 'bi-box', NULL, 37, 1),
(58, 'Environmental Health/Safety Equipment', 'official-038-environmental-health-safety-equipment', 'bi-box', NULL, 38, 1),
(59, 'Events Management', 'official-039-events-management', 'bi-box', NULL, 39, 1),
(60, 'Fertilizers', 'official-040-fertilizers', 'bi-box', NULL, 40, 1),
(61, 'Financial and Insurance Services', 'official-041-financial-and-insurance-services', 'bi-box', NULL, 41, 1),
(62, 'Fire Fighting & Rescue and Safety Equipment', 'official-042-fire-fighting-rescue-and-safety-equipment', 'bi-box', NULL, 42, 1),
(63, 'Fixtures', 'official-043-fixtures', 'bi-box', NULL, 43, 1),
(64, 'Food Processing Equipment', 'official-044-food-processing-equipment', 'bi-box', NULL, 44, 1),
(65, 'Food Stuff', 'official-045-food-stuff', 'bi-box', NULL, 45, 1),
(66, 'Freight Forwarder Services', 'official-046-freight-forwarder-services', 'bi-box', NULL, 46, 1),
(67, 'Fuels/Fuel Additives & Lubricants & Anti Corrosive', 'official-047-fuels-fuel-additives-lubricants-anti-corrosive', 'bi-box', NULL, 47, 1),
(68, 'Funeral and Associated Services', 'official-048-funeral-and-associated-services', 'bi-box', NULL, 48, 1),
(69, 'Furniture', 'official-049-furniture', 'bi-box', NULL, 49, 1),
(70, 'Furniture Parts and Accessories', 'official-050-furniture-parts-and-accessories', 'bi-box', NULL, 50, 1),
(71, 'Games and Toys', 'official-051-games-and-toys', 'bi-box', NULL, 51, 1),
(72, 'Gaming Equipment and Paraphernalia', 'official-052-gaming-equipment-and-paraphernalia', 'bi-box', NULL, 52, 1),
(73, 'Garments', 'official-053-garments', 'bi-box', NULL, 53, 1),
(74, 'General Contractor', 'official-054-general-contractor', 'bi-box', NULL, 54, 1),
(75, 'General Engineering Services', 'official-055-general-engineering-services', 'bi-box', NULL, 55, 1),
(76, 'General Merchandise', 'official-056-general-merchandise', 'bi-box', NULL, 56, 1),
(77, 'General Repair and Maintenance Services', 'official-057-general-repair-and-maintenance-services', 'bi-box', NULL, 57, 1),
(78, 'Geotechnical Instrumentation', 'official-058-geotechnical-instrumentation', 'bi-box', NULL, 58, 1),
(79, 'Grocery Items', 'official-059-grocery-items', 'bi-box', NULL, 59, 1),
(80, 'Guns and Weapons', 'official-060-guns-and-weapons', 'bi-box', NULL, 60, 1),
(81, 'Hardware and Construction Supplies', 'official-061-hardware-and-construction-supplies', 'bi-box', NULL, 61, 1),
(82, 'Hospital / Medical Equipment', 'official-062-hospital-medical-equipment', 'bi-box', NULL, 62, 1),
(83, 'Hospital / Medical Equipment Services', 'official-063-hospital-medical-equipment-services', 'bi-box', NULL, 63, 1),
(84, 'Hotel and Lodging and Meeting Facilities', 'official-064-hotel-and-lodging-and-meeting-facilities', 'bi-box', NULL, 64, 1),
(85, 'Hydrological Instruments', 'official-065-hydrological-instruments', 'bi-box', NULL, 65, 1),
(86, 'Industrial Machinery and Equipment', 'official-066-industrial-machinery-and-equipment', 'bi-box', NULL, 66, 1),
(87, 'Industrial pumps and compressors', 'official-067-industrial-pumps-and-compressors', 'bi-box', NULL, 67, 1),
(88, 'Industrial Safety Equipment', 'official-068-industrial-safety-equipment', 'bi-box', NULL, 68, 1),
(89, 'Information Technology', 'official-069-information-technology', 'bi-box', NULL, 69, 1),
(90, 'Information Technology Parts & Accessories & Perip', 'official-070-information-technology-parts-accessories-perip', 'bi-box', NULL, 70, 1),
(91, 'Institutional food services equipment', 'official-071-institutional-food-services-equipment', 'bi-box', NULL, 71, 1),
(92, 'Internet Services', 'official-072-internet-services', 'bi-box', NULL, 72, 1),
(93, 'Investigative Equipment', 'official-073-investigative-equipment', 'bi-box', NULL, 73, 1),
(94, 'IT Broadcasting and Telecommunications', 'official-074-it-broadcasting-and-telecommunications', 'bi-box', NULL, 74, 1),
(95, 'Janitorial Equipment', 'official-075-janitorial-equipment', 'bi-box', NULL, 75, 1),
(96, 'Janitorial Services', 'official-076-janitorial-services', 'bi-box', NULL, 76, 1),
(97, 'Janitorial Supplies', 'official-077-janitorial-supplies', 'bi-box', NULL, 77, 1),
(98, 'Kitchenware', 'official-078-kitchenware', 'bi-box', NULL, 78, 1),
(99, 'Laboratory Supplies and Equipment', 'official-079-laboratory-supplies-and-equipment', 'bi-box', NULL, 79, 1),
(100, 'Landscaping Services', 'official-080-landscaping-services', 'bi-box', NULL, 80, 1),
(101, 'Laundry Services', 'official-081-laundry-services', 'bi-box', NULL, 81, 1),
(102, 'Lease and Rental of Property or Building', 'official-082-lease-and-rental-of-property-or-building', 'bi-box', NULL, 82, 1),
(103, 'Lifting equipment and accessories', 'official-083-lifting-equipment-and-accessories', 'bi-box', NULL, 83, 1),
(104, 'Live Animals (Livestock, Birds, Live fish & etc..)', 'official-084-live-animals-livestock-birds-live-fish-etc', 'bi-box', NULL, 84, 1),
(105, 'Machine Tools', 'official-085-machine-tools', 'bi-box', NULL, 85, 1),
(106, 'Marine Transport', 'official-086-marine-transport', 'bi-box', NULL, 86, 1),
(107, 'Market Research Services', 'official-087-market-research-services', 'bi-box', NULL, 87, 1),
(108, 'Medical and Dental Equipment', 'official-088-medical-and-dental-equipment', 'bi-box', NULL, 88, 1),
(109, 'Medical Supplies and Laboratory Instrument', 'official-089-medical-supplies-and-laboratory-instrument', 'bi-box', NULL, 89, 1),
(110, 'Metal Fabrication', 'official-090-metal-fabrication', 'bi-box', NULL, 90, 1),
(111, 'Meteorological Equipments and Instruments', 'official-091-meteorological-equipments-and-instruments', 'bi-box', NULL, 91, 1),
(112, 'Musical Instrument Parts and Accessories', 'official-092-musical-instrument-parts-and-accessories', 'bi-box', NULL, 92, 1),
(113, 'Musical Instruments', 'official-093-musical-instruments', 'bi-box', NULL, 93, 1),
(114, 'Navigation Equipment', 'official-094-navigation-equipment', 'bi-box', NULL, 94, 1),
(115, 'Newspapers', 'official-095-newspapers', 'bi-box', NULL, 95, 1),
(116, 'Office Equipment', 'official-096-office-equipment', 'bi-box', NULL, 96, 1),
(117, 'Office Equipment Parts and Accessories', 'official-097-office-equipment-parts-and-accessories', 'bi-box', NULL, 97, 1),
(118, 'Office Equipment Supplies and Consumables', 'official-098-office-equipment-supplies-and-consumables', 'bi-box', NULL, 98, 1),
(119, 'Office Supplies and Devices', 'official-099-office-supplies-and-devices', 'bi-box', NULL, 99, 1),
(120, 'Oil/Heat Chemical Resistant Rubber', 'official-100-oil-heat-chemical-resistant-rubber', 'bi-box', NULL, 100, 1),
(121, 'Packaging Supplies and Materials', 'official-101-packaging-supplies-and-materials', 'bi-box', NULL, 101, 1),
(122, 'Packed Food Distributor', 'official-102-packed-food-distributor', 'bi-box', NULL, 102, 1),
(123, 'Paper Materials and Products', 'official-103-paper-materials-and-products', 'bi-box', NULL, 103, 1),
(124, 'Personal Care Products', 'official-104-personal-care-products', 'bi-box', NULL, 104, 1),
(125, 'Pest Control Products', 'official-105-pest-control-products', 'bi-box', NULL, 105, 1),
(126, 'Photographic Equipment', 'official-106-photographic-equipment', 'bi-box', NULL, 106, 1),
(127, 'Photographic Parts, Supplies and Accessories', 'official-107-photographic-parts-supplies-and-accessories', 'bi-box', NULL, 107, 1),
(128, 'Photography Services', 'official-108-photography-services', 'bi-box', NULL, 108, 1),
(129, 'Plastic Products', 'official-109-plastic-products', 'bi-box', NULL, 109, 1),
(130, 'Power Generation and Distribution Machinery', 'official-110-power-generation-and-distribution-machinery', 'bi-box', NULL, 110, 1),
(131, 'Print and Broadcast and Aerial Advertising', 'official-111-print-and-broadcast-and-aerial-advertising', 'bi-box', NULL, 111, 1),
(132, 'Printing Services', 'official-112-printing-services', 'bi-box', NULL, 112, 1),
(133, 'Printing Supplies', 'official-113-printing-supplies', 'bi-box', NULL, 113, 1),
(134, 'Public Relations Programs or Services', 'official-114-public-relations-programs-or-services', 'bi-box', NULL, 114, 1),
(135, 'Purses, handbags and bags', 'official-115-purses-handbags-and-bags', 'bi-box', NULL, 115, 1),
(136, 'Pyrotechnics and Fireworks', 'official-116-pyrotechnics-and-fireworks', 'bi-box', NULL, 116, 1),
(137, 'Quartermaster Items', 'official-117-quartermaster-items', 'bi-box', NULL, 117, 1),
(138, 'Radiological/Diagnostic Equipment', 'official-118-radiological-diagnostic-equipment', 'bi-box', NULL, 118, 1),
(139, 'Real Estate Development and Maintenance', 'official-119-real-estate-development-and-maintenance', 'bi-box', NULL, 119, 1),
(140, 'Rice Milling Services', 'official-120-rice-milling-services', 'bi-box', NULL, 120, 1),
(141, 'Safety and Occupational Products', 'official-121-safety-and-occupational-products', 'bi-box', NULL, 121, 1),
(142, 'Sale of Property or Building', 'official-122-sale-of-property-or-building', 'bi-box', NULL, 122, 1),
(143, 'Security Services', 'official-123-security-services', 'bi-box', NULL, 123, 1),
(144, 'Security Surveillance and Detection Equipment', 'official-124-security-surveillance-and-detection-equipment', 'bi-box', NULL, 124, 1),
(145, 'Services', 'official-125-services', 'bi-box', NULL, 125, 1),
(146, 'Signage and Accessories', 'official-126-signage-and-accessories', 'bi-box', NULL, 126, 1),
(147, 'Sporting Goods', 'official-127-sporting-goods', 'bi-box', NULL, 127, 1),
(148, 'Structured Cabling', 'official-128-structured-cabling', 'bi-box', NULL, 128, 1),
(149, 'Surveying Instruments', 'official-129-surveying-instruments', 'bi-box', NULL, 129, 1),
(150, 'Surveying Services', 'official-130-surveying-services', 'bi-box', NULL, 130, 1),
(151, 'Systems Integration', 'official-131-systems-integration', 'bi-box', NULL, 131, 1),
(152, 'Telecommunications Engineering', 'official-132-telecommunications-engineering', 'bi-box', NULL, 132, 1),
(153, 'Telecommunications Provider', 'official-133-telecommunications-provider', 'bi-box', NULL, 133, 1),
(154, 'Textiles', 'official-134-textiles', 'bi-box', NULL, 134, 1),
(155, 'Timepieces and Jewelry and Gemstone Products', 'official-135-timepieces-and-jewelry-and-gemstone-products', 'bi-box', NULL, 135, 1),
(156, 'Tokens and Awards', 'official-136-tokens-and-awards', 'bi-box', NULL, 136, 1),
(157, 'Traffic Control Systems', 'official-137-traffic-control-systems', 'bi-box', NULL, 137, 1),
(158, 'Transmission and Distribution Lines', 'official-138-transmission-and-distribution-lines', 'bi-box', NULL, 138, 1),
(159, 'Transportation and Communications Services', 'official-139-transportation-and-communications-services', 'bi-box', NULL, 139, 1),
(160, 'Travel, Food, Lodging and Entertainment Services', 'official-140-travel-food-lodging-and-entertainment-services', 'bi-box', NULL, 140, 1),
(161, 'Vehicle Parts and Accessories', 'official-141-vehicle-parts-and-accessories', 'bi-box', NULL, 141, 1),
(162, 'Vehicle Repair and Maintenance', 'official-142-vehicle-repair-and-maintenance', 'bi-box', NULL, 142, 1),
(163, 'Vehicles', 'official-143-vehicles', 'bi-box', NULL, 143, 1),
(164, 'Veterinary Products and Supplies', 'official-144-veterinary-products-and-supplies', 'bi-box', NULL, 144, 1),
(165, 'Video Production Services', 'official-145-video-production-services', 'bi-box', NULL, 145, 1),
(166, 'Well Drilling and Construction Services', 'official-146-well-drilling-and-construction-services', 'bi-box', NULL, 146, 1),
(167, 'Waste Management and Recycling', 'official-147-waste-management-and-recycling', 'bi-box', NULL, 147, 1),
(168, 'Water and Waste Water Treatment Supply & Disposal', 'official-148-water-and-waste-water-treatment-supply-disposal', 'bi-box', NULL, 148, 1),
(169, 'Water Service Connection Materials/Fittings', 'official-149-water-service-connection-materials-fittings', 'bi-box', NULL, 149, 1);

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
(1, 'Super Administrator', 'admin@ourgreathomestyle.com', '$2y$10$SqJ2VZOzJb6dxm/yhL0x9ONrktyERSbRR/EVEa7LNcyqZYC7BeyNG', NULL, NULL, 'Active', 0, '2026-12-23 12:06:51', '2026-12-21 21:20:42'),
(2, 'Clarissa Navanes', 'clarissa.oghsdc@gmail.com', '$2y$10$ETniPbRkYqZJ3TeFL2kIZ.yKSulUkKksypAkd0f85fjUYimRxDI62', NULL, NULL, 'Active', 1, '2026-12-22 14:53:17', '2026-12-21 22:16:21'),
(3, 'Reynalyn Pacatang', 'reynalyn.oghsdc@gmail.com', '$2y$10$.Cj7Odub27sskyj98clGVe8L3ahsX.mYdEuMp.jY3qnz.FeF3wH5i', 7, 9, 'Active', 1, NULL, '2026-12-21 22:28:42');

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
(1, 1, 1, '2026-12-21 21:20:42'),
(5, 3, 2, '2026-12-21 22:28:42'),
(6, 3, 3, '2026-12-21 22:28:42'),
(7, 2, 2, '2026-12-21 22:29:47'),
(8, 2, 3, '2026-12-21 22:29:47'),
(9, 2, 5, '2026-12-21 22:29:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_announcements_created_by` (`created_by`);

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=276;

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
