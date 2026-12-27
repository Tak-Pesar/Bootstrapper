[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / todoItem

# todoItem

An item of a todo list

```tl
todoItem#cba9a52f id:int title:TextWithEntities = TodoItem;
```

* ID : `#cba9a52f`
* Schema : API , Layer 233
* Added : [Layer 205](../../layer/205/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/todoItem/](https://tl.liveproto.dev/constructor/todoItem/)
* Telegram docs : [core.telegram.org/constructor/todoItem](https://core.telegram.org/constructor/todoItem)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `int` | Required | ID of the item, a positive (non-zero) integer unique within the current list |
| `title` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Text of the item, maximum length equal to todo\_item\_length\_max |

## Type

[`TodoItem`](../../type/TodoItem/README.md)

## Related

[`storyItem`](../../constructor/storyItem/README.md) , [`todoCompletion`](../../constructor/todoCompletion/README.md) , [`todoList`](../../constructor/todoList/README.md) , [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`storyItemDeleted`](../../constructor/storyItemDeleted/README.md) , [`storyItemSkipped`](../../constructor/storyItemSkipped/README.md) , [`inputStickerSetItem`](../../constructor/inputStickerSetItem/README.md) , [`messageActionTodoCompletions`](../../constructor/messageActionTodoCompletions/README.md)

## Layer history

* [Layer 205](../../layer/205/README.md) : Added
