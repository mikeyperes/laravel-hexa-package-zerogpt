# What this package owns

The connection to ZeroGPT: its AI detection and what its answer means.

- `api.zerogpt.com`: the outside service's own address.

## How to call it

- Call `hexa_package_zerogpt\Services\ZeroGptService::detect`: how much of a text is AI-written and the sentences marked.
- Call `hexa_package_zerogpt\Services\ZeroGptService::testConnection`: whether the saved key works.
