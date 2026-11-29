# Deadlock Simulator

An interactive Resource Allocation Graph Visualizer and
Analyzer developed as an Operating Systems semester project.

## Project Objective

The application aims to demonstrate resource allocation,
deadlock detection, Banker's safety algorithm and
deadlock recovery through an interactive web interface.

## Team Members

- Dua
- Hassan
- Nasreen

## Technology Stack

- Java 17
- Spring Boot 4.2.0
- HTML
- CSS
- JavaScript
- Maven Wrapper
- JUnit
- Git and GitHub

Graph visualization technology is yet to be finalized.

## Prerequisites

- JDK 17 or a compatible newer JDK
- Git
- IntelliJ IDEA or Visual Studio Code
- Internet connection for the initial dependency download

A separate Maven installation is not required.

## Getting Started

### 1. Clone the repository

```bash
git clone https://github.com/hz605413-dot/OS-PROJECT.git
cd OS-PROJECT/deadlock-simulator
```

If the repository is already cloned, pull the latest
changes instead.

### 2. Open the application

Open the deadlock-simulator folder in IntelliJ IDEA
or Visual Studio Code.

For VS Code, the following extensions are recommended:

- Extension Pack for Java
- Spring Boot Extension Pack

Configure the project to use Java 17.

### 3. Verify Maven Wrapper

Windows:

```powershell
.\mvnw.cmd -version
```

Linux or macOS:

```bash
./mvnw -version
```

### 4. Run the application

Windows:

```powershell
.\mvnw.cmd spring-boot:run
```

Linux or macOS:

```bash
./mvnw spring-boot:run
```

Open the following URL in a browser:

http://localhost:8080

Click Check Backend Status to verify frontend and
backend communication.

To stop the application, press Ctrl + C.

## Running Tests

Windows:

```powershell
.\mvnw.cmd test
```

Linux or macOS:

```bash
./mvnw test
```

## Project Structure

- model: Shared process and resource data models.
- algorithm: Deadlock detection and safety algorithms.
- controller: REST API endpoints.
- service: Simulation and resource management.
- recovery: Deadlock recovery strategies.
- dto: Data transfer objects.
- resources/static: HTML, CSS and JavaScript files.
- test: Automated tests.
- docs: Project documentation.

## Architecture

For further information, see
[Application Architecture](docs/ARCHITECTURE.md).

## Collaboration Guidelines

- Pull the latest changes before starting a task.
- Create a separate branch for each assigned feature.
- Use clear and meaningful commit messages.
- Test changes before pushing.
- Create pull requests before merging into main.
- Do not commit IDE-specific or generated build files.

## Current Status

Completed:

- Initial Spring Boot setup.
- Java and Maven configuration.
- Basic frontend interface.
- Backend status API.
- Frontend-backend integration.
- Initial application context test.

Planned:

- Process and resource data models.
- Resource request and release simulation.
- Interactive Resource Allocation Graph.
- Deadlock detection.
- Banker's safety algorithm.
- Deadlock recovery.
- Recovery cost analysis.
- Functional and integration testing.