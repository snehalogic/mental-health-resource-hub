-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 14, 2025 at 06:30 PM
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
-- Database: `mentalhealth`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `health_issue` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `user_id`, `health_issue`, `title`, `content`, `created_at`) VALUES
(1, 1, 'Anxiety', 'The Reality of Anxiety – Breaking Free from the Grip of Worry', 'Anxiety is a feeling many are familiar with, but for some, it becomes an overwhelming presence in their lives. It’s not just about occasional nervousness before a big presentation or an important life event—it’s a constant state of worry and fear, often without a clear reason. Anxiety disorders affect millions worldwide, and the impact can be debilitating, interfering with work, relationships, and everyday activities.\r\n\r\nSymptoms of anxiety include racing thoughts, a heightened sense of fear, physical symptoms like heart palpitations, sweating, and difficulty breathing. Those with anxiety often feel trapped in a cycle of overthinking, where the “what-ifs” can consume every moment of their day. It’s important to recognize that anxiety is not just in the mind—it has physical manifestations too.\r\n\r\nThe good news is that anxiety can be managed and reduced with the right strategies. Therapy, particularly Cognitive Behavioral Therapy (CBT), is a common and effective treatment. Mindfulness practices, physical exercise, and relaxation techniques like deep breathing exercises can also help in reducing anxiety. Medication may be an option for some, and it’s important to speak to a healthcare provider to determine the best approach.\r\n\r\nFor anyone experiencing anxiety, reaching out for help is the first step toward regaining control. It’s okay not to be okay, and there is no shame in seeking professional guidance. With the right support, anxiety doesn’t have to define your life.', '2025-03-22 12:48:38'),
(2, 1, 'Anxiety', 'Coping with Anxiety – Strategies for Finding Calm', 'Anxiety is a common experience that everyone faces at some point, but for some, it becomes a daily battle. Whether it’s the fear of a future event, a specific phobia, or a general sense of unease, anxiety can feel overwhelming and all-consuming. It can affect how you think, feel, and behave, and often, it disrupts daily life.\r\n\r\nAnxiety often comes with physical symptoms such as increased heart rate, shallow breathing, dizziness, or even nausea. These symptoms can feel like a constant state of emergency, making it hard to relax or focus on anything else. The good news is, there are ways to manage anxiety and reduce its grip on your life.\r\n\r\nOne of the most effective ways to cope with anxiety is through mindfulness and relaxation techniques. Practicing mindfulness allows you to become more aware of your thoughts and feelings without judgment, which helps reduce the intensity of anxious feelings. Breathing exercises and meditation can also help calm the nervous system and bring you back to a place of calm.\r\n\r\nTherapy, especially Cognitive Behavioral Therapy (CBT), can help individuals identify and challenge negative thought patterns that fuel anxiety. For some, medication prescribed by a healthcare provider can be helpful in managing anxiety symptoms. Physical activity, a healthy diet, and adequate sleep also play an essential role in managing anxiety.\r\n\r\nWhile it may feel like anxiety has a tight grip on you, it\'s important to remember that it’s manageable. With the right tools, support, and mindset, you can regain control of your life and find peace amidst the storm.\r\n\r\n\r\n\r\n', '2025-03-22 12:50:27'),
(3, 1, 'Depression', 'Understanding Depression – A Silent Struggle', 'Depression is often misunderstood as just feeling sad, but it’s much deeper. It’s a persistent sense of emptiness that can affect every aspect of life, from work to relationships to personal well-being. For those who have never experienced depression, it may seem like a choice or something that can be easily \"snapped out of.\" In reality, depression is a complex mental health condition that stems from a combination of genetic, biological, environmental, and psychological factors.\r\n\r\nSymptoms of depression include feelings of hopelessness, loss of interest in activities once enjoyed, constant fatigue, and difficulty concentrating. It often leads to physical symptoms like changes in sleep and appetite. Despite these challenges, it’s crucial to understand that depression is treatable. Therapy, medication, lifestyle changes, and support from loved ones can significantly improve the quality of life.\r\n\r\nHowever, stigma remains one of the biggest barriers for those seeking help. People often fear being judged or misunderstood, which makes it harder to open up about their feelings. It’s essential to create an environment where mental health is prioritized, and seeking support is seen as a strength, not a weakness.\r\n\r\nIf you or someone you know is struggling with depression, remember that you’re not alone, and help is available. The journey to healing starts with the first step: acknowledging the struggle.', '2025-03-22 12:51:19'),
(4, 1, 'Depression', ' The Hidden Struggles of Depression – More Than Just Sadness', 'Depression is more than just feeling down or having a bad day. It\'s a persistent and overwhelming feeling of sadness, emptiness, or numbness that affects one\'s ability to function. Unlike occasional feelings of sadness, depression lingers, making even the simplest tasks feel like a monumental effort. It affects the way you think, feel, and interact with the world around you, leading to a sense of disconnection from loved ones, interests, and even yourself.\r\n\r\nThe causes of depression are complex and multifaceted. Genetics, brain chemistry, life experiences, and trauma can all play a role in the development of depression. It doesn’t discriminate—it can affect anyone, regardless of age, gender, or background. Symptoms vary, but common signs include persistent sadness, loss of interest in activities once enjoyed, fatigue, changes in appetite or sleep patterns, and feelings of worthlessness or guilt.\r\n\r\nDepression often goes unnoticed because people may hide their feelings out of fear of judgment or misunderstanding. Many individuals suffering from depression may seem fine on the outside, masking their true emotions. It’s crucial for friends and family to be supportive, offering a listening ear and encouraging open conversations about mental health.\r\n\r\nTreatment for depression is possible, with options including therapy, medication, and lifestyle changes. Recovery doesn’t happen overnight, but with patience, support, and professional help, those living with depression can find hope and healing. It’s important to remind yourself or others that it\'s okay to ask for help and take that first step toward recovery.\r\n\r\n', '2025-03-22 12:52:06'),
(7, 1, 'Stress', ' Understanding Stress – Finding Balance in a Fast-Paced World', 'In today’s fast-paced world, stress has become a near-constant companion for many of us. Whether it’s the pressure of meeting deadlines, juggling personal and professional responsibilities, or the constant bombardment of information, stress can feel overwhelming and relentless. But what exactly is stress, and why does it affect us so deeply?\r\n\r\nStress is the body’s natural response to perceived challenges or threats. In short bursts, stress can be motivating and even helpful, pushing us to meet deadlines or perform at our best in a challenging situation. This is known as \"acute stress,\" and it can help us rise to the occasion. However, when stress becomes chronic—lingering for weeks, months, or even years—it can have serious effects on both our physical and mental health.\r\n\r\nChronic stress can lead to a range of health problems, such as anxiety, depression, digestive issues, and heart disease. The constant release of stress hormones like cortisol can weaken the immune system and disrupt sleep patterns. This not only affects our overall well-being but can also reduce our ability to think clearly and make rational decisions, making it harder to cope with daily challenges.\r\n\r\nOne of the most crucial steps in managing stress is recognizing its sources. Common stressors include work pressures, financial worries, relationship issues, and health concerns. While it’s impossible to completely eliminate stress from our lives, there are effective strategies to cope with it.\r\n\r\nMindfulness and relaxation techniques, such as deep breathing exercises, meditation, and yoga, are all proven to help reduce stress. Regular physical activity is also an excellent way to relieve stress, as it releases endorphins—natural chemicals that help improve mood. Additionally, getting enough sleep, maintaining a healthy diet, and reaching out for support from friends or a therapist can go a long way in managing stress levels.\r\n\r\nUltimately, the key to managing stress is finding balance. It’s essential to make time for self-care and recognize when we need a break. With the right strategies in place, we can reduce the impact of stress and lead healthier, more fulfilling lives.', '2025-03-22 13:05:08'),
(8, 1, 'Stress', 'Understanding Stress: Causes, Effects, and Coping Mechanisms', 'Stress is a natural response to the demands and pressures of daily life. While a little stress can be motivating and help us perform under pressure, chronic stress can take a serious toll on both our mental and physical health.\r\n\r\nThe causes of stress can vary widely from person to person. For some, stress may stem from work pressures, relationship challenges, or financial difficulties. Others may experience stress from ongoing health issues or life changes such as moving or losing a loved one. Regardless of the source, the effects of stress can manifest in many ways. Mentally, it can lead to anxiety, depression, and difficulty concentrating. Physically, stress may cause headaches, muscle tension, or sleep disturbances, and it can even contribute to more serious health problems like heart disease and high blood pressure.\r\n\r\nLearning to manage stress is crucial for maintaining well-being. Effective coping strategies include practicing relaxation techniques such as deep breathing, meditation, or yoga. Regular exercise, maintaining a balanced diet, and getting adequate sleep also play an important role in stress management. Additionally, seeking support from friends, family, or a therapist can provide much-needed emotional relief during stressful times.\r\n\r\nIt’s important to recognize when stress becomes overwhelming and to take steps to address it. By understanding the causes and implementing healthy coping mechanisms, we can reduce the negative impacts of stress and lead healthier, more balanced lives.', '2025-03-22 13:22:42');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `complaint_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `user_name`, `complaint_text`, `created_at`) VALUES
(1, 'Anonymous', 'im facing issue while giving feedback', '2025-04-03 18:43:59'),
(2, 'Anonymous', 'i hate this interface', '2025-04-14 16:05:12');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_name`, `description`, `venue`, `event_date`, `event_time`, `created_at`) VALUES
(1, 'at', 'wfwgeghe', 'alibag', '2025-03-04', '12:00:00', '2025-04-03 19:14:18'),
(2, 'depression relief_based seminar', 'qqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq', 'panvel', '2025-12-06', '14:30:00', '2025-04-03 19:33:05');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `feedback_text` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `user_name`, `feedback_text`, `rating`, `user_id`) VALUES
(1, 'rahul', 'ffff', NULL, NULL),
(2, 'rahul', 'ffff', NULL, NULL),
(3, 'rahul', 'aaaa', 5, NULL),
(4, 'John Doe', 'i hate this', 5, NULL),
(5, 'John Doe', 'a', 5, NULL),
(6, 'John Doe', 'n', 5, NULL),
(7, 'John Doe', 'hh', 5, NULL),
(8, 'John Doe', 'hh', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `journal_entries`
--

CREATE TABLE `journal_entries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `entry` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `journal_entries`
--

INSERT INTO `journal_entries` (`id`, `user_id`, `entry`, `created_at`) VALUES
(1, 1, 'Test journal entry', '2025-04-02 09:51:15'),
(3, 1, 'VIVA RONALDO', '2025-04-02 10:28:22'),
(4, 1, 'hello', '2025-04-02 10:35:18'),
(5, 1, 'real madrid is my favourite football club', '2025-04-02 10:38:06'),
(6, 1, 'i am happy', '2025-04-03 04:56:39');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `report_type` varchar(50) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `contact_number` varchar(15) DEFAULT NULL,
  `mental_health_issue` varchar(50) DEFAULT NULL,
  `emergency_contact_name` varchar(100) DEFAULT NULL,
  `emergency_contact_phone` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `email`, `contact_number`, `mental_health_issue`, `emergency_contact_name`, `emergency_contact_phone`) VALUES
(4, 'war', '$2y$10$5DAIs5foMeP1Bt9ahrq8d.NmwiK9vvWcF7BX/wcD/YF17Ml6n9IcS', 'rahul', 'fwgg@gmail.com', '112345667', 'PTSD', 'ggg', '1234567890'),
(5, 'admin', 'admin@123', 'Admin User', 'admin@example.com', '1234567890', NULL, NULL, NULL);



--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `journal_entries`
--
ALTER TABLE `journal_entries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `journal_entries`
--
ALTER TABLE `journal_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
