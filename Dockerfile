# Use Debian-based JDK image (includes apt-get)
FROM openjdk:24-jdk-bookworm

# Install Python for simple HTTP server
RUN apt-get update && apt-get install -y python3

# Set working directory
WORKDIR /app

# Copy your static NoteNexus website
COPY src/main/webapp /app

# Expose port 8080
EXPOSE 8080

# Start a Python web server
CMD ["python3", "-m", "http.server", "8080"]
