from flask import Flask, request, jsonify
from flask_uploads import UploadSet, configure_uploads, IMAGES
import os
import time

app = Flask(__name__)

# Set up the upload directory
app.config['UPLOADED_PHOTOS_DEST'] = 'uploads/'
photos = UploadSet('photos', IMAGES)
configure_uploads(app, photos)

# Ensure the upload directory exists
if not os.path.exists(app.config['UPLOADED_PHOTOS_DEST']):
    os.makedirs(app.config['UPLOADED_PHOTOS_DEST'])

# Route to handle the payment form submission
@app.route('/submit_payment', methods=['POST'])
def submit_payment():
    # Get form fields
    email = request.form.get('email')
    phone = request.form.get('phone')
    payment_method = request.form.get('payment_method')
    amount = request.form.get('amount')
    reference = request.form.get(f'{payment_method}_reference', '')

    # Validate required fields
    if not email or not phone or not payment_method or not amount:
        return jsonify({"error": "Missing required fields"}), 400

    # Handle file upload (if any)
    screenshot = request.files.get(f'{payment_method}_screenshot')
    screenshot_path = ''
    
    if screenshot:
        timestamp = str(int(time.time()))  # Unique timestamp for file name
        screenshot_path = os.path.join(app.config['UPLOADED_PHOTOS_DEST'], f"{timestamp}_{screenshot.filename}")
        screenshot.save(screenshot_path)

    # Prepare the response
    response = {
        "status": "success",
        "message": "Payment submitted successfully",
        "data": {
            "email": email,
            "phone": phone,
            "payment_method": payment_method,
            "amount": amount,
            "reference": reference,
            "screenshot_path": screenshot_path
        }
    }

    return jsonify(response)


if __name__ == '__main__':
    app.run(debug=True, port=5000)
