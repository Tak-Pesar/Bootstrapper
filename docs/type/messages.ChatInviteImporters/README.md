[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / ChatInviteImporters

# messages.ChatInviteImporters

List of users that imported a chat invitation link

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.ChatInviteImporters/](https://tl.liveproto.dev/type/messages.ChatInviteImporters/)
* Telegram docs : [core.telegram.org/type/messages.ChatInviteImporters](https://core.telegram.org/type/messages.ChatInviteImporters)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.chatInviteImporters`](../../constructor/messages.chatInviteImporters/README.md) | `#81b6b00a` | Info about the users that joined the chat using a specific chat invite |

## Signature

```tl
messages.chatInviteImporters#81b6b00a count:int importers:Vector<ChatInviteImporter> users:Vector<User> = messages.ChatInviteImporters;
```

## Used by

### Returned by 1

[`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
