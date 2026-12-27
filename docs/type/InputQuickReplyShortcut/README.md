[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputQuickReplyShortcut

# InputQuickReplyShortcut

Represents a quick reply shortcut

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputQuickReplyShortcut/](https://tl.liveproto.dev/type/InputQuickReplyShortcut/)
* Telegram docs : [core.telegram.org/type/InputQuickReplyShortcut](https://core.telegram.org/type/InputQuickReplyShortcut)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputQuickReplyShortcut`](../../constructor/inputQuickReplyShortcut/README.md) | `#24596d41` | Selects a quick reply shortcut by name |
| [`inputQuickReplyShortcutId`](../../constructor/inputQuickReplyShortcutId/README.md) | `#01190cf1` | Selects a quick reply shortcut by its numeric ID |

## Signature

```tl
inputQuickReplyShortcut#24596d41 shortcut:string = InputQuickReplyShortcut;
inputQuickReplyShortcutId#1190cf1 shortcut_id:int = InputQuickReplyShortcut;
```

## Used by

### Accepted by 5

[`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.sendMultiMedia`](../../method/messages.sendMultiMedia/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
