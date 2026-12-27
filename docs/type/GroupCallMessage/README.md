[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / GroupCallMessage

# GroupCallMessage

Represents an in-call message, emoji reaction , paid live story comment or standalone paid live story donation

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/GroupCallMessage/](https://tl.liveproto.dev/type/GroupCallMessage/)
* Telegram docs : [core.telegram.org/type/GroupCallMessage](https://core.telegram.org/type/GroupCallMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`groupCallMessage`](../../constructor/groupCallMessage/README.md) | `#1a8afc7e` | Represents an in-call message , emoji reaction, paid live story comment or standalone paid live story donation |

## Signature

```tl
groupCallMessage#1a8afc7e flags:# from_admin:flags.1?true id:int from_id:Peer date:int message:TextWithEntities paid_message_stars:flags.0?long = GroupCallMessage;
```

## Used by

### Contained in 1

[`updateGroupCallMessage`](../../constructor/updateGroupCallMessage/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Added
