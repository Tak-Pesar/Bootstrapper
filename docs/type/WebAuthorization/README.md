[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WebAuthorization

# WebAuthorization

Web authorization

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WebAuthorization/](https://tl.liveproto.dev/type/WebAuthorization/)
* Telegram docs : [core.telegram.org/type/WebAuthorization](https://core.telegram.org/type/WebAuthorization)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`webAuthorization`](../../constructor/webAuthorization/README.md) | `#a6f8f452` | Represents a bot logged in using the Telegram login widget |

## Signature

```tl
webAuthorization#a6f8f452 hash:long bot_id:long domain:string browser:string platform:string date_created:int date_active:int ip:string region:string = WebAuthorization;
```

## Used by

### Contained in 1

[`account.webAuthorizations`](../../constructor/account.webAuthorizations/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Added
