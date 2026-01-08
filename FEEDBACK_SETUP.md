# Feedback System Setup Guide

## Overview
This feedback system allows customers to submit feedback through your website and receive automatic email notifications. The admin panel helps you manage and track all customer feedback.

## Features
✅ Customer feedback form with star rating  
✅ Subject categorization  
✅ Automatic email notifications to admin  
✅ Confirmation emails sent to customers  
✅ Admin feedback management dashboard  
✅ Search and filter capabilities  
✅ Feedback status tracking (New, Read, Responded)  

## Files Created/Modified

### New Files:
1. **`feedback.php`** - Backend API for processing feedback submissions
2. **`create_feedback_table.php`** - Database table setup script
3. **`admin/feedback.php`** - Admin feedback management dashboard
4. **`FEEDBACK_SETUP.md`** - This setup guide

### Modified Files:
1. **`index.php`** - Added feedback section with form and styling

## Setup Instructions

### Step 1: Create Database Table
1. Open your browser and navigate to:
   ```
   http://localhost/app/tailoring_web/create_feedback_table.php
   ```
2. You should see a success message confirming the table creation

### Step 2: Configure Email Settings (Optional but Recommended)
For production use, configure your email sending settings. In `feedback.php`, you can customize:

**Default Configuration:**
- Emails are sent to: `kiruthikap121297@gmail.com`
- From address: Automatically set to customer's email

**To change email address:**
Edit line ~60 in `feedback.php`:
```php
$to = 'your-email@example.com';  // Change this
```

### Step 3: Test the Feedback Form
1. Navigate to your website's home page
2. Scroll to the "Share Your Feedback" section
3. Fill out the form and submit
4. You should receive an email notification

### Step 4: Access Admin Feedback Panel
1. Log in to admin panel: `http://localhost/app/tailoring_web/admin/login.php`
2. Click on "Feedback" in the sidebar
3. Manage all customer feedback from the dashboard

## Form Fields

### Customer Form (index.php#feedback)
- **Name** (Required) - Customer's full name
- **Email** (Required) - Customer's email address
- **Phone** (Optional) - Customer's phone number
- **Subject** (Required) - Feedback category:
  - Quality of Work
  - Customer Service
  - Pricing
  - Delivery Time
  - Design & Creativity
  - Overall Experience
  - Suggestion
  - Other
- **Rating** (Optional) - Star rating (1-5 stars)
- **Message** (Required) - Detailed feedback (min. 10 characters)

### Admin Dashboard Features
- **View all feedback** - See all customer submissions
- **Search & Filter** - Find feedback by status or keywords
- **Status Management** - Mark feedback as New, Read, or Responded
- **Statistics** - Track feedback metrics
- **Email Information** - View customer contact details

## Database Structure

### Feedback Table
```sql
CREATE TABLE feedback (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  subject VARCHAR(255) NOT NULL,
  message LONGTEXT NOT NULL,
  rating INT DEFAULT 0,
  status VARCHAR(50) DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
```

## Email Notifications

### Sent to Admin:
- Customer name, email, and phone
- Feedback subject and message
- Star rating
- Submission timestamp
- Unique feedback ID for tracking

### Sent to Customer:
- Confirmation that feedback was received
- Reference ID for follow-up
- Business contact information
- Thank you message

## API Endpoints

### POST `/feedback.php`
Submit customer feedback

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "+91 98765 43210",
  "subject": "Quality",
  "message": "Great work on the embroidery designs!",
  "rating": 5
}
```

**Response (Success):**
```json
{
  "success": true,
  "message": "Thank you for your feedback!",
  "feedback_id": 123
}
```

**Response (Error):**
```json
{
  "success": false,
  "errors": ["Error message 1", "Error message 2"]
}
```

## Troubleshooting

### Issue: Database table not created
**Solution:**
- Ensure your database exists and is accessible
- Check database credentials in `config/database.php`
- Run `create_feedback_table.php` again

### Issue: Emails not being sent
**Solution:**
- Check if your server has mail() function enabled
- For production, use SMTP configuration instead
- Contact your hosting provider if mail() is disabled

### Issue: Form validation errors
**Solution:**
- Ensure all required fields are filled
- Email must be valid format
- Message must be at least 10 characters
- Clear form and try again

## Security Considerations

✅ **CSRF Protection** - Form tokens recommended (add to production)  
✅ **Input Validation** - All inputs validated on server side  
✅ **SQL Injection Prevention** - Using prepared statements  
✅ **XSS Prevention** - Output is HTML escaped  
✅ **Email Sanitization** - Email addresses validated  

## Customization Options

### Change Admin Email:
Edit `feedback.php` line 60:
```php
$to = 'admin@yourdomain.com';
```

### Modify Email Template:
Edit the HTML email templates starting at line 89 in `feedback.php`

### Change Feedback Categories:
Edit the select options in `index.php` around line 1100

### Customize Admin Panel:
Edit styling in `admin/feedback.php` or modify the dashboard layout

## Maintenance

### Regular Tasks:
- Check admin feedback panel weekly
- Respond to new feedback promptly
- Archive old feedback periodically
- Monitor email deliverability

### Database Cleanup (Optional):
To backup and archive old feedback:
```sql
-- Backup feedback older than 6 months
SELECT * INTO OUTFILE 'feedback_archive.csv'
FIELDS TERMINATED BY ',' LINES TERMINATED BY '\n'
FROM feedback WHERE created_at < DATE_SUB(NOW(), INTERVAL 6 MONTH);
```

## Support & Help

For issues or questions:
1. Check the troubleshooting section above
2. Review the code comments in feedback.php
3. Contact your hosting provider for email issues
4. Check error logs in admin/feedback.php page

## Version History

**v1.0** (Current)
- Initial feedback system implementation
- Email notifications
- Admin dashboard
- Search and filtering

---

**Last Updated:** November 2024  
**For:** Kiruthika Women's Tailoring & Embroidery
