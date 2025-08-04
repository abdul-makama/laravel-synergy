import sys
import json

# Mock database
users = {
    "1": {"name": "John Doe", "phone": "123-456-7890"},
    "2": {"name": "Jane Smith", "phone": "987-654-3210"}
}

def main():
    user_id = sys.argv[1]
    user = users.get(user_id, {"name": "Unknown", "phone": "N/A"})
    print(json.dumps(user))

if __name__ == "__main__":
    main()