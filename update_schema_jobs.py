import sqlite3
import os

# db/update_schema_jobs.py

DB_PATH = os.path.join(os.path.dirname(__file__), 'job_portal.db')

def update_schema():
    try:
        conn = sqlite3.connect(DB_PATH)
        cursor = conn.cursor()
        
        # Add category
        try:
            cursor.execute("ALTER TABLE job ADD COLUMN category TEXT")
            print("Added 'category' column.")
        except sqlite3.OperationalError as e:
            print(f"Category column might exist: {e}")

        # Add contact_number
        try:
            cursor.execute("ALTER TABLE job ADD COLUMN contact_number TEXT")
            print("Added 'contact_number' column.")
        except sqlite3.OperationalError as e:
            print(f"Contact Number column might exist: {e}")

        conn.commit()
        print("Schema update complete.")
        conn.close()
        
    except sqlite3.Error as e:
        print(f"An error occurred: {e}")

if __name__ == '__main__':
    update_schema()
