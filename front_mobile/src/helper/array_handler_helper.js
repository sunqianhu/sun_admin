/**
 * 是否为空
 * @param {*} arr
 * @returns
 */
const isEmpty = (arr) => {
  return (Array.isArray(arr) && arr.length === 0) || !arr;
};

export default {
  isEmpty,
};
