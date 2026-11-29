# Deadlock Simulator — Application Architecture

## 1. Project Overview

The Deadlock Simulator is an interactive web application designed to demonstrate operating system resource allocation, deadlock detection, safety analysis and deadlock recovery.

## 2. Technology Stack

| Component | Technology |
|---|---|
| Programming language | Java 17 |
| Backend framework | Spring Boot 4.2.0 |
| Frontend | HTML, CSS, JavaScript |
| Build management | Maven Wrapper |
| Web server | Embedded Apache Tomcat |
| Testing | JUnit |
| Version control | Git and GitHub |
| Development environment | IntelliJ IDEA or VS Code |
| Graph visualization | To be determined |

## 3. Architectural Approach

The application follows a layered modular monolithic architecture.

All modules belong to a single application while maintaining separate responsibilities. The frontend communicates with the Java backend through HTTP APIs.

The core operating system algorithms will remain independent of frontend rendering and HTTP communication wherever possible.

## 4. Package Structure

| Package | Responsibility |
|---|---|
| model | Process, resource and system state representations |
| algorithm | Banker's safety algorithm and deadlock detection |
| controller | HTTP requests, API endpoints and responses |
| service | Resource management and simulation coordination |
| recovery | Recovery strategies and victim selection |
| dto | Data transfer between the frontend and backend |

## 5. Application Workflow

1. The user interacts with the web interface.
2. JavaScript sends an HTTP request to the backend.
3. The appropriate controller receives the request.
4. The service layer coordinates the requested operation.
5. The relevant algorithm or recovery module processes the system state.
6. The backend returns the operation result.
7. The frontend updates the graph and displays the results.

## 6. Shared System State Requirements

The application must maintain a consistent representation of:

- Processes and their unique identifiers.
- Resource types and total instance counts.
- Current resource allocations.
- Maximum resource demands.
- Outstanding resource requests.
- Available resource instances.
- Process status.
- Process priority, completed work and estimated restart cost for recovery evaluation.

Available resources should be calculated from total resources minus currently allocated resources.

Maximum resource demand and outstanding resource requests must be represented separately because they serve different purposes in safety analysis and deadlock detection.

The graph and algorithms should derive their information from the same authoritative simulation state.

Exact class definitions, method signatures and data representations will be agreed upon with the team during data model development.

## 7. Design Principles

- Separation of concerns.
- Single responsibility principle.
- Modular and maintainable code.
- Consistent shared data representation.
- Input validation and error handling.
- Avoidance of unnecessary code duplication.
- Independent testing of core algorithms.

## 8. Collaboration

Each team member should develop assigned features on a separate Git branch.

Changes should be tested before merging into the main branch through pull requests.

IDE-specific configuration and generated build files must not be committed.

## 9. Current Implementation Status

The initial application foundation includes:

- Spring Boot application initialization.
- Maven Wrapper configuration.
- Basic HTML, CSS and JavaScript interface.
- Backend status REST endpoint at /api/status.
- Verified frontend-backend communication.
- Passing Spring Boot application context test.

The actual simulation algorithms, data models, graph visualization and recovery functionalities will be implemented in subsequent phases.