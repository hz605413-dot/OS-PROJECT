Deadlock Simulator – Requirements Analysis

1. Project Overview

The Deadlock Simulator is a web application that helps users understand how processes and resources work in an operating system.

It shows how resources are given to processes, how deadlocks happen, how the system checks its safety, and how a deadlock can be handled.

2. Functional Requirements

2.1 Process Management

- The system should allow users to add and manage processes.
- Every process should have a unique ID.
- The system should keep information about each process.

2.2 Resource Management

- The system should allow different types of resources.
- It should keep a record of total, allocated, and available resources.
- It should allow resources to be given to processes.
- It should allow processes to release their resources.

2.3 Deadlock Detection

- The system should check which resources are allocated to processes.
- It should check which resources are still requested by processes.
- It should identify processes that are stuck because they cannot get the resources they need.
- It should show whether a deadlock exists or not.

2.4 Safety Analysis

- The system should use the Banker's Safety Algorithm.
- It should check whether the system is in a safe or unsafe state.
- It should find and display a safe sequence if one is available.

2.5 Deadlock Recovery

- The system should check which process can be selected for recovery.
- It should calculate the recovery cost of possible processes.
- It should recommend a suitable process for recovery.
- It should explain why that process was selected.

2.6 Result Visualization

- The system should show deadlock detection results.
- It should show whether the system is safe or unsafe.
- It should display the Resource Allocation Graph.
- It should highlight processes and resources involved in a deadlock.
- It should display the safe sequence when available.

3. Non-Functional Requirements

- The application should be easy to use.
- The code should be well organized and easy to understand.
- The system should check user inputs and handle incorrect data.
- The algorithms should be tested separately.
- The frontend and backend should communicate with each other through HTTP requests.

4. Technology Requirements

The project will use the following technologies:

- Java 17: To write the backend code.
- Spring Boot: To build and manage the backend application.
- HTML: To create the webpage structure.
- CSS: To design the webpage.
- JavaScript: To make the webpage interactive.
- Maven Wrapper: To build and run the project and manage its dependencies.
- JUnit: To test the Java code.
- Git and GitHub: To manage project files and work with team members.