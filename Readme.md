i have 2 folders here:
1. vuk-erp is the legacy php code , which i needed to separate the process and database access and move it to the erp-api folder
2. erp-api , which is the new codebase build with golang, designed for api endpoint and contains business logic and database access

workflow : 
1. focus on the module that needs to be process
2. scan what folders and files associated with our module on focus, create documentation for it
3. find out what routes established there for the specific module, split routes between the one for page request and the one for backend process.specify the files associated with it
4. 