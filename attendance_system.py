import cv2, face_recognition, mysql.connector, pickle, numpy as np
from datetime import datetime

# Database connection
db = mysql.connector.connect(host="localhost", user="root", password="", database="collegedb")
cursor = db.cursor()

# Encodings fetch karein
cursor.execute("SELECT reg_no, face_encoding FROM students_info WHERE face_encoding IS NOT NULL")
data = cursor.fetchall()
known_encodings = [pickle.loads(d[1]) for d in data]
known_regs = [d[0] for d in data]

video_capture = cv2.VideoCapture(0)
print("Camera started. Press 'q' to quit.")

while True:
    ret, frame = video_capture.read()
    rgb_frame = cv2.cvtColor(frame, cv2.COLOR_BGR2RGB)
    face_locations = face_recognition.face_locations(rgb_frame)
    face_encodings = face_recognition.face_encodings(rgb_frame, face_locations)

    for face_encoding in face_encodings:
        matches = face_recognition.compare_faces(known_encodings, face_encoding)
        if True in matches:
            reg_no = known_regs[matches.index(True)]
            today = datetime.now().strftime('%Y-%m-%d')
            time_now = datetime.now().strftime('%H:%M:%S')
            
            # Check if already marked
            cursor.execute("SELECT * FROM attendance_records WHERE reg_no=%s AND date=%s", (reg_no, today))
            if cursor.fetchone() is None:
                cursor.execute("INSERT INTO attendance_records (reg_no, date, punch_in, status) VALUES (%s, %s, %s, 'Present')", (reg_no, today, time_now))
                db.commit()
                print(f"Attendance marked for {reg_no}")

    cv2.imshow('Face Recognition Attendance', frame)
    if cv2.waitKey(1) & 0xFF == ord('q'): break

video_capture.release()
cv2.destroyAllWindows()