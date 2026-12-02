Deadlock Simulator – Algorithm Inputs and Outputs

1. Introduction

This document explains the information required by the deadlock detection and safety algorithms and the results produced by them.

2. Deadlock Detection Inputs

The deadlock detection algorithm requires the following inputs:

Processes:
The list of processes currently running in the system.

Resources:
The resource types and their total instances.

Available:
The number of resource instances currently available.

Allocation:
The resources currently allocated to each process.

Request:
The additional resources currently requested by each process.

3. Deadlock Detection Outputs

The algorithm will return:

- Deadlock detected or not detected.
- List of deadlocked processes.
- Explanation of the detection result.

4. Safety Algorithm Inputs

The Banker's Safety Algorithm requires:

Available:
The number of currently available resources.

Allocation:
The resources currently allocated to each process.

Maximum:
The maximum resources required by each process.

Need:
The remaining resources required by each process.

Need = Maximum - Allocation

5. Safety Algorithm Outputs

The algorithm will return:

- Safe or unsafe system state.
- Safe sequence, if one exists.
- Explanation of the safety result.

6. Conclusion

The inputs and outputs help the system analyze resource allocation, detect deadlocks, and check whether the system is in a safe state.