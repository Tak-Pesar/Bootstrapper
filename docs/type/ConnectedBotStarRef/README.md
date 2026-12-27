[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ConnectedBotStarRef

# ConnectedBotStarRef

Info about an active affiliate program we have with a Mini App

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ConnectedBotStarRef/](https://tl.liveproto.dev/type/ConnectedBotStarRef/)
* Telegram docs : [core.telegram.org/type/ConnectedBotStarRef](https://core.telegram.org/type/ConnectedBotStarRef)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`connectedBotStarRef`](../../constructor/connectedBotStarRef/README.md) | `#19a13f71` | Info about an active affiliate program we have with a Mini App |

## Signature

```tl
connectedBotStarRef#19a13f71 flags:# revoked:flags.1?true url:string date:int bot_id:long commission_permille:int duration_months:flags.0?int participants:long revenue:long = ConnectedBotStarRef;
```

## Used by

### Contained in 1

[`payments.connectedStarRefBots`](../../constructor/payments.connectedStarRefBots/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
