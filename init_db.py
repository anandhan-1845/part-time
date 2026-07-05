import sqlite3
import os

# db/init_db.py

DB_PATH = os.path.join(os.path.dirname(__file__), 'job_portal.db')

def init_db():
    try:
        conn = sqlite3.connect(DB_PATH)
        cursor = conn.cursor()
        
        # Enable foreign keys
        cursor.execute("PRAGMA foreign_keys = ON;")
        
        # 1. Admin Table
        cursor.execute("""
        CREATE TABLE IF NOT EXISTS admin (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
        """)
        
        # 2. Employer Table
        cursor.execute("""
        CREATE TABLE IF NOT EXISTS employer (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            company_name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            phone TEXT,
            address TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
        """)
        
        # 3. Employee Table
        cursor.execute("""
        CREATE TABLE IF NOT EXISTS employee (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            full_name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            resume_link TEXT,
            skills TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
        """)
        
        # 4. Job Table
        cursor.execute("""
        CREATE TABLE IF NOT EXISTS job (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            employer_id INTEGER NOT NULL,
            title TEXT NOT NULL,
            description TEXT NOT NULL,
            salary TEXT,
            status TEXT DEFAULT 'open',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (employer_id) REFERENCES employer(id) ON DELETE CASCADE
        )
        """)
        
        # 5. Job Request (Application) Table
        cursor.execute("""
        CREATE TABLE IF NOT EXISTS job_request (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            job_id INTEGER NOT NULL,
            employee_id INTEGER NOT NULL,
            status TEXT DEFAULT 'pending',
            applied_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (job_id) REFERENCES job(id) ON DELETE CASCADE,
            FOREIGN KEY (employee_id) REFERENCES employee(id) ON DELETE CASCADE
        )
        """)
        
        # 6. Job History
        cursor.execute("""
        CREATE TABLE IF NOT EXISTS job_history (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            employee_id INTEGER NOT NULL,
            job_title TEXT NOT NULL,
            company_name TEXT NOT NULL,
            start_date DATE,
            end_date DATE,
            description TEXT,
            FOREIGN KEY (employee_id) REFERENCES employee(id) ON DELETE CASCADE
        )
        """)
        
        # 7. Rating Table
        cursor.execute("""
        CREATE TABLE IF NOT EXISTS rating (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            job_id INTEGER,
            from_user_role TEXT NOT NULL,
            from_user_id INTEGER NOT NULL,
            to_user_id INTEGER NOT NULL,
            score INTEGER CHECK(score >= 1 AND score <= 5),
            comment TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (job_id) REFERENCES job(id) ON DELETE SET NULL
        )
        """)
        
        # Insert default admin (PHP password_hash default is bcrypt, python bcrypt is separate lib)
        # We will skip admin insert here since we can't easily replicate PHP's password_hash in stdlib python without bcrypt module.
        # Or we can insert it with a placeholder and update it later via PHP if needed, but for now we focus on tables.
        # Actually, let's just create the tables. Admin creation can be a separate PHP script or assumed done.
        
        conn.commit()
        print("Database initialized successfully.")
        conn.close()
        
    except sqlite3.Error as e:
        print(f"An error occurred: {e}")

if __name__ == '__main__':
    init_db()
