[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / SponsoredMessages

# messages.SponsoredMessages

A set of sponsored messages associated with a channel

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.SponsoredMessages/](https://tl.liveproto.dev/type/messages.SponsoredMessages/)
* Telegram docs : [core.telegram.org/type/messages.SponsoredMessages](https://core.telegram.org/type/messages.SponsoredMessages)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md) | `#ffda656d` | A set of sponsored messages associated to a channel |
| [`messages.sponsoredMessagesEmpty`](../../constructor/messages.sponsoredMessagesEmpty/README.md) | `#1839490f` | No sponsored messages are available |

## Signature

```tl
messages.sponsoredMessages#ffda656d flags:# posts_between:flags.0?int start_delay:flags.1?int between_delay:flags.2?int messages:Vector<SponsoredMessage> chats:Vector<Chat> users:Vector<User> = messages.SponsoredMessages;
messages.sponsoredMessagesEmpty#1839490f = messages.SponsoredMessages;
```

## Used by

### Returned by 1

[`messages.getSponsoredMessages`](../../method/messages.getSponsoredMessages/README.md)

## Layer history

* [Layer 132](../../layer/132/README.md) : Added
