<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Software Licenses for WHMCS"></p>

# HiTechCloud Software Licenses for WHMCS: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Software Licenses from HiTechCloud as a WHMCS product: order, renewal and customer controls.

Download: [PowerPoint](hitechcloud-whmcs-licenses-en.pptx) · [PDF](hitechcloud-whmcs-licenses-en.pdf)

## Control panel and OS licenses beside your servers

| Before | With this project |
| --- | --- |
| License keys are bought one by one and copied into emails | CreateAccount places the order and pays it from your credit |
| A failed payment can turn into a second order | A retry pays the same invoice and never orders twice |
| Customers email support to find their license key again | The customer opens the license key on the service page |

## What the WHMCS module does

<img src="images/features-en.png" alt="Order on payment; License key on request; License status; Renewal and upgrade; Clear suspension; Admin service tab">

## From paid invoice to an active license

<img src="images/flow-en.png" alt="Customer pays → Module orders → Invoice settled → License active">

## What the zip contains and needs

| Part | What it does |
| --- | --- |
| hitechcloud_licenses.php | WHMCS functions: create, suspend, renew, terminate, change package, client and admin areas |
| lib/LicensesGroup.php | Actions, product keywords and service overview of this group |
| templates/clientarea.tpl | Service page the customer sees |
| hitechcloud-whmcs-core | Required addon: credentials, HTTP client on the official PHP SDK, import, daily sync |

## Install on WHMCS

1. Install and configure hitechcloud-whmcs-core
2. Unzip this module into the WHMCS root
3. Import products of this group in Addons, HiTechCloud Reseller
4. Check price and description, then unhide the products

```bash
unzip hitechcloud-whmcs-licenses-<version>.zip \
  -d /path/to/whmcs

# Addons > HiTechCloud Reseller > Import
#   module: hitechcloud_licenses
# optional: System Settings > Servers
#   type: hitechcloud_licenses
#   hostname: ote.hitechcloud.vn (test)
#   password: your API token
```

## Check these before you sell

- **Core addon required.** The module does not run without hitechcloud-whmcs-core: WHMCS 8.x, PHP 8.1 to 8.4
- **Terminate is a request.** Cancellation is sent for end of period or immediately; it is reported as a request, not as a finished deletion
- **Test on OTE first.** The automated tests use WHMCS stand-ins and a mocked API. OTE simulates writes, nothing is provisioned or billed
- **No suspend in the API.** The HiTechCloud service keeps running and stays billed to you, even when WHMCS shows it as suspended

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-whmcs-licenses-en.pdf)
