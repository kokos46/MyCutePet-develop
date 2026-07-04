import React from "react";
import { Component } from "react";

class ErrorBoundary extends React.Component {
    constructor(props) {
        super(props);
        this.state = { hasError: false, error: null };
    }

    static getDerivedStateFromError(error) {
        // Обновляем состояние при ошибке
        return { hasError: true, error };
    }

    componentDidCatch(error, errorInfo) {
        // Можно логировать ошибку на сервер
        console.error("Ошибка в компоненте:", error, errorInfo);
    }

    render() {
        if (this.state.hasError) {
            return <h2>Что-то пошло не так 😢</h2>;
        }

        return this.props.children;
    }
}

export default ErrorBoundary;
