[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MessageFwdHeader

# MessageFwdHeader

Info about a forwarded message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MessageFwdHeader/](https://tl.liveproto.dev/type/MessageFwdHeader/)
* Telegram docs : [core.telegram.org/type/MessageFwdHeader](https://core.telegram.org/type/MessageFwdHeader)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messageFwdHeader`](../../constructor/messageFwdHeader/README.md) | `#4e4df4bb` | Info about a forwarded message |

## Signature

```tl
messageFwdHeader#4e4df4bb flags:# imported:flags.7?true saved_out:flags.11?true from_id:flags.0?Peer from_name:flags.5?string date:int channel_post:flags.2?int post_author:flags.3?string saved_from_peer:flags.4?Peer saved_from_msg_id:flags.4?int saved_from_id:flags.8?Peer saved_from_name:flags.9?string saved_date:flags.10?int psa_type:flags.6?string = MessageFwdHeader;
```

## Used by

### Contained in 4

[`message`](../../constructor/message/README.md) , [`messageReplyHeader`](../../constructor/messageReplyHeader/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md)

## Layer history

* [Layer 48](../../layer/48/README.md) : Added
