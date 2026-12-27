[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webAuthorization

# webAuthorization

Represents a bot logged in using the Telegram login widget

```tl
webAuthorization#a6f8f452 hash:long bot_id:long domain:string browser:string platform:string date_created:int date_active:int ip:string region:string = WebAuthorization;
```

* ID : `#a6f8f452`
* Schema : API , Layer 233
* Added : [Layer 76](../../layer/76/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webAuthorization/](https://tl.liveproto.dev/constructor/webAuthorization/)
* Telegram docs : [core.telegram.org/constructor/webAuthorization](https://core.telegram.org/constructor/webAuthorization)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Authorization hash |
| `bot_id` | `long` | Required | Bot ID |
| `domain` | `string` | Required | The domain name of the website on which the user has logged in |
| `browser` | `string` | Required | Browser user-agent |
| `platform` | `string` | Required | Platform |
| `date_created` | `int` | Required | When was the web session created |
| `date_active` | `int` | Required | When was the web session last active |
| `ip` | `string` | Required | IP address |
| `region` | `string` | Required | Region, determined from IP address |

## Type

[`WebAuthorization`](../../type/WebAuthorization/README.md)

## Related

[`authorization`](../../constructor/authorization/README.md) , [`webDocument`](../../constructor/webDocument/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`inputWebDocument`](../../constructor/inputWebDocument/README.md) , [`updateNewAuthorization`](../../constructor/updateNewAuthorization/README.md) , [`updateWebPage`](../../constructor/updateWebPage/README.md) , [`webDomainException`](../../constructor/webDomainException/README.md) , [`webPageEmpty`](../../constructor/webPageEmpty/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Added
