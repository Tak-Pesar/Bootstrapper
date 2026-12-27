[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChatInviteImporter

# ChatInviteImporter

When and which user joined the chat using a chat invite

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChatInviteImporter/](https://tl.liveproto.dev/type/ChatInviteImporter/)
* Telegram docs : [core.telegram.org/type/ChatInviteImporter](https://core.telegram.org/type/ChatInviteImporter)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatInviteImporter`](../../constructor/chatInviteImporter/README.md) | `#8c5adfd9` | When and which user joined the chat using a chat invite |

## Signature

```tl
chatInviteImporter#8c5adfd9 flags:# requested:flags.0?true via_chatlist:flags.3?true user_id:long date:int about:flags.2?string approved_by:flags.1?long = ChatInviteImporter;
```

## Used by

### Contained in 1

[`messages.chatInviteImporters`](../../constructor/messages.chatInviteImporters/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
