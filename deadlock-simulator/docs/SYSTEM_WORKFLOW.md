Deadlock Simulator – System Workflow

1. Introduction

This document explains how the Deadlock Simulator works from start to finish. It describes how users interact with the application and how the system processes their actions.

2. System Workflow

Step 1: Open the Application

The user opens the Deadlock Simulator in a web browser.

Step 2: Add Processes and Resources

The user adds processes and resource types to the system. Each process has a unique ID, and resources have their own types and available instances.

Step 3: Resource Allocation and Requests

The user can allocate resources to processes, request additional resources, or release resources.

Step 4: Update Resource Allocation Graph

The system updates the Resource Allocation Graph according to the current resource allocations and requests.

Step 5: Run Deadlock Detection

The user runs the deadlock detection algorithm. The system checks the allocated and requested resources to identify whether a deadlock exists.

Step 6: Run Safety Analysis

The system can also run the Banker's Safety Algorithm to check whether the current resource allocation is in a safe state.

Step 7: Display Results

The application displays the results, including:

- Deadlock or deadlock-free status
- Safe or unsafe state
- Deadlocked processes, if any
- Safe sequence, if one exists
- Explanation of the results

Step 8: Deadlock Recovery

If a deadlock is detected, the system can provide recovery suggestions. It can help identify a process that may be selected for recovery.

Step 9: Update the System

Whenever the user changes resource requests, allocations, or releases, the system updates the information. The user can run the algorithms again to see the updated results.

3. Frontend and Backend Workflow

1. The user performs an action on the frontend.
2. JavaScript sends an HTTP request to the backend.
3. The Controller receives the request.
4. The Service processes the request.
5. The Algorithm performs the required calculation.
6. The backend sends the result to the frontend.
7. The frontend displays the result to the user.

4. Conclusion

The Deadlock Simulator provides an interactive way to understand resource allocation, deadlock detection, safety analysis, and deadlock recovery in an operating system.